<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User; // Ensure the User model is imported

class ImportCompleted extends Notification implements ShouldQueue
{
    use Queueable;

    protected $importType;
    protected $totalRows;
    protected $successfulRows;
    protected $failedRows;
    protected $failedRowsDetails;
    protected $criticalError;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $importType, int $totalRows, int $successfulRows, int $failedRows, array $failedRowsDetails = [], ?string $criticalError = null)
    {
        $this->importType = $importType;
        $this->totalRows = $totalRows;
        $this->successfulRows = $successfulRows;
        $this->failedRows = $failedRows;
        $this->failedRowsDetails = $failedRowsDetails;
        $this->criticalError = $criticalError;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $subject = ($this->failedRows > 0 || $this->criticalError)
            ? "Action Required: Issues with your Bulk {$this->importType} Import"
            : "Success: Your Bulk {$this->importType} Import has Completed";

        $mailMessage = (new MailMessage)
                    ->subject($subject)
                    ->greeting('Hello ' . $notifiable->name . ',');

        // --- 1. Handle Critical Errors (e.g., file not found) ---
        if ($this->criticalError) {
            return $mailMessage->error()
                ->line("The bulk import for **{$this->importType}** could not be processed due to a critical error.")
                ->line("**Error Message:** {$this->criticalError}")
                ->line("Please check your ZIP archive or CSV file structure and try uploading again.");
        }

        // --- 2. Standard Summary for All Other Runs ---
        $mailMessage->line("The bulk import for **{$this->importType}** has finished processing.")
                    ->line("Here is a summary of the results:")
                    ->line("- **Total Data Rows Found:** {$this->totalRows}")
                    ->line("- **Successfully Imported:** {$this->successfulRows}")
                    ->line("- **Failed to Import:** {$this->failedRows}");

        // --- 3. Provide Detailed, Actionable Feedback for Failures ---
        if ($this->failedRows > 0) {
            $mailMessage->line("\n---")
                        ->line('**Details of Failed Rows:**')
                        ->line("The following rows from your CSV file could not be imported. Please correct the data in your file and re-upload **only the corrected rows**.");

            foreach ($this->failedRowsDetails as $failure) {
                $identifier = $failure['data']['title'] ?? $failure['data']['email'] ?? 'N/A';
                
                $mailMessage->line("\n**- CSV Row Number:** `{$failure['row_number']}` (Identifier: *{$identifier}*)")
                            ->line("> **Reason for Failure:** {$failure['error']}");
            }
        }

        $routeNamePrefix = $notifiable->role_id == 1 ? 'admin.' : 'librarian.';
        $resourceName = ($this->importType === 'books') ? 'books.' : 'members.';
        $finalRouteName = $routeNamePrefix . $resourceName . 'index';
        $mailMessage->action('View ' . ucfirst($this->importType), url(route($finalRouteName)));
        
        return $mailMessage;
    }

    /**
     * Get the array representation for the database log.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'import_type' => $this->importType,
            'summary' => "{$this->successfulRows} out of {$this->totalRows} {$this->importType} were imported. {$this->failedRows} failed.",
            'critical_error' => $this->criticalError,
            'failures' => $this->failedRowsDetails,
        ];
    }
}