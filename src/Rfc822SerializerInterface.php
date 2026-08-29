<?php

declare(strict_types=1);

namespace Switon\Mail;

/**
 * Serializes MessageInterface to RFC 5322 wire form (headers + MIME body) and applies SMTP dot-stuffing.
 *
 * Guidance: use this when a validated message must become SMTP DATA payload text without exposing MIME details to callers.
 *
 * @see \Switon\Mail\Rfc822Serializer
 * @see \Switon\Mail\Mailer
 */
interface Rfc822SerializerInterface
{
    /**
     * Build the headers and MIME body before SMTP dot-stuffing.
     *
     * @param bool $omitBccInHeaders Pass `true` for SMTP delivery. With only Bcc recipients,
     *     the visible To header then names the undisclosed recipients group.
     */
    public function serialize(MessageInterface $message, bool $omitBccInHeaders): string;

    /** Escape leading dots for a raw SMTP writer. The cURL transport already does this. */
    public function dotStuff(string $payload): string;
}
