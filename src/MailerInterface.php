<?php

declare(strict_types=1);

namespace Switon\Mail;

use Switon\Core\Attribute\AiEntry;

/**
 * Send email via compose() and send() using the configured SMTP transport.
 *
 * Guidance: Compose with the configured sender via `compose()` and keep SMTP details inside the mailer.
 * `send()` is synchronous. Background delivery requires a separate job in the application.
 *
 * Road-signs:
 * - message composition / recipients / attachments: Message / Address / Attachment
 * - SMTP transport / serialization: ConnectionInterface / Rfc822SerializerInterface
 * - delivery events: MailSending / MailSent / MailFailed
 * - invalid message / failed delivery: InvalidMessageException / DeliveryException
 * - background email jobs: Queued / QueueInterface (switon/queue)
 *
 * @see \Switon\Mail\Message
 * @see \Switon\Mail\Address
 * @see \Switon\Mail\Attachment
 * @see \Switon\Mail\Mailer
 * @see \Switon\Mail\MessageInterface
 * @see \Switon\Mail\Rfc822SerializerInterface
 * @see \Switon\Mail\ConnectionInterface
 * @see \Switon\Mail\Exception\InvalidMessageException
 * @see \Switon\Mail\Exception\DeliveryException
 * @see \Switon\Mail\AttachmentInterface
 * @see \Switon\Mail\Event\MailSending
 * @see \Switon\Mail\Event\MailSent
 * @see \Switon\Mail\Event\MailFailed
 * @see \Switon\Queue\Attribute\Queued
 * @see \Switon\Queue\QueueInterface
 */
#[AiEntry('mail', 'email', 'mailer', 'smtp', 'send-mail', 'email-attachment')]
interface MailerInterface
{
    /**
     * Creates a new message pre-filled with the mailer's default sender.
     */
    public function compose(): Message;

    /**
     * Submit one message synchronously. SMTP acceptance does not guarantee inbox delivery.
     * A MailSent listener can throw after acceptance without triggering MailFailed.
     * Avoid retrying solely because send() threw.
     *
     * Provide a sender and at least one To, Cc or Bcc recipient. An empty body is allowed.
     * Missing recipients fail before `MailSending`. Only a failure during preparation
     * or submission triggers `MailFailed`. The SMTP envelope combines all three lists
     * and deduplicates addresses case-insensitively.
     *
     * @throws \Switon\Mail\Exception\InvalidMessageException
     * @throws \Switon\Mail\Exception\DeliveryException
     */
    public function send(MessageInterface $message): void;
}
