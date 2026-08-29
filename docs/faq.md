# Mail FAQ {#mail-faq}

## Why did the previous customer receive the next customer's mail? {#compose-choice}

`to()`, `cc()` and `bcc()` append. `get()` returns the same object. Compose a fresh message
inside the loop for each customer. Reusing the mailer is expected.

## Why is my custom header missing? {#missing-header}

The serializer owns addressing, `Date`, `Message-ID`, `Subject` and the main MIME headers.
It skips reserved names regardless of case. Use `replyTo()`, `subject()` or `messageId()` for
those fields. Use `header('X-Order-Id', '42')` for a single-line application field. Setting `x-order-id` again replaces its value and keeps the first spelling.

## Can I see who received a blind copy? {#bcc-headers}

A listener can inspect `$event->message->getBcc()`. The default event JSON includes only
`To` addresses and the subject, plus elapsed time for result events. The SMTP message omits
the `Bcc` header. Avoid logging the complete message when the distribution list is private.

## Can `send()` throw after the relay accepted the message? {#retries-and-background}

Yes. A `MailSent` listener exception reaches the caller without triggering `MailFailed`.
Retrying the entire send can duplicate mail. Recover the failed listener operation separately.
A lost connection while waiting for the final SMTP reply can also leave acceptance uncertain.

The mailer has no built-in queue or retry loop. When scheduling retries in a worker, track
the application operation that requested the email. A fixed `Message-ID` alone cannot
guarantee that recipients see only one copy.

## Why did a send fail before the SMTP timeout? {#burst-slowdown}

The default pool has one connection. A second concurrent send can exhaust the one-second
`pool_timeout` while the first is still within its ten-second SMTP `timeout`.
Check pool contention before increasing the transfer timeout.

## Why does STARTTLS fail on a TLS-enabled relay? {#encryption-error}

Check how the relay expects the connection to begin. `starttls` starts with SMTP and then
requests an upgrade. `ssl` starts TLS immediately. The port and encryption mode are configured
separately. See [configuration](README.md#configuration) for common pairings.
