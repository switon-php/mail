<?php

declare(strict_types=1);

namespace Switon\Mail\Exception;

/**
 * A required address is missing or a message field cannot be serialized safely.
 *
 * @see \Switon\Mail\Message::getFrom()
 * @see \Switon\Mail\Mailer
 */
class InvalidMessageException extends MailException
{
}
