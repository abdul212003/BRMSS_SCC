<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\BudgetRequestModel;

class BudgetRejected extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(BudgetRequestModel $budgetRequest)
    {
        $this->budgetRequest = $budgetRequest;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Budget Rejected - '. $this->budgetRequest->request_id,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.budget-rejected',
            with: [
                'request' => $this->budgetRequest,
                'date' => $this->budgetRequest->date,
                'requested_by' => $this->budgetRequest->requested_by,
                'department' => $this->budgetRequest->department,
                'particulars' => $this->budgetRequest->particulars,
                'total' => $this->budgetRequest->total,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
