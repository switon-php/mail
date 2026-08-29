<?php

declare(strict_types=1);

namespace Switon\Mail;

/**
 * Outbound mail (headers + bodies + attachments); typically a {@see Message} instance.
 *
 * Guidance: Build messages through `MailerInterface::compose()` or `Message::compose()`.
 * Validate sender and recipients before delivery. An empty body is valid and
 * serializes as an empty `text/plain` part by default.
 *
 * Road-signs:
 * - sender / recipients: AddressInterface
 * - email attachments: AttachmentInterface
 * - SMTP delivery: MailerInterface::send()
 * - message encoding: Rfc822SerializerInterface
 *
 * @see \Switon\Mail\MailerInterface
 * @see \Switon\Mail\Mailer
 * @see \Switon\Mail\AddressInterface
 * @see \Switon\Mail\AttachmentInterface
 * @see \Switon\Mail\Rfc822SerializerInterface
 */
interface MessageInterface
{
    /** Returns the sender address used for the SMTP envelope and RFC 5322 headers. */
    public function getFrom(): AddressInterface;

    /** @return list<AddressInterface> */
    public function getTo(): array;

    /** @return list<AddressInterface> */
    public function getCc(): array;

    /** @return list<AddressInterface> */
    public function getBcc(): array;

    public function getReplyTo(): ?AddressInterface;

    /** Returns the subject line exactly as configured by the caller. */
    public function getSubject(): string;

    /** Returns the plain-text body, or null when not set. */
    public function getTextBody(): ?string;

    /** Returns the HTML body, or null when not set. */
    public function getHtmlBody(): ?string;

    /** @return list<AttachmentInterface> */
    public function getAttachments(): array;

    /**
     * Extra RFC 5322 headers not covered by dedicated accessors (single value per name).
     *
     * @return array<string, string>
     */
    public function getHeaders(): array;

    /** Optional Message-ID header value without angle brackets; null if the mailer should generate it. */
    public function getMessageId(): ?string;
}
