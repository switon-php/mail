# Mail Package {#mail-package}

`Switon\Mail\MailerInterface` submits one message synchronously. A successful SMTP submission
means the relay accepted the message. Final delivery to the inbox happens later.

**Key features:**

- `compose()` starts a fresh message with the configured sender.
- One message can contain both text and HTML, plus binary attachments.
- The mailer combines recipients for SMTP and keeps blind copies out of the visible headers.

## Installation {#installation}

Requires PHP 8.3+ and `ext-curl` with SMTP support.

```bash
composer require switon/mail
```

## Quick Start {#quick-start}

Configure `switon.yml` with your relay's host and sender. This example assumes a relay that
accepts STARTTLS without SMTP authentication. Supply both credentials when the relay requires login.

```yaml
Switon\Mail\MailerInterface:
  class: Switon\Mail\Mailer
  host: smtp.example.com
  port: 587
  encryption: starttls
  username: ''
  password: ''
  from: receipts@example.com
  from_name: Receipts
```

Inject `Switon\Mail\MailerInterface` as `$mailer`. The message returned by `compose()` can go straight to `send()`.

```php
use Switon\Mail\Address;

$message = $mailer->compose()
    ->to(new Address('ada@example.com', 'Ada'))
    ->subject('Order 42 shipped')
    ->text('Your order is on its way.');

$mailer->send($message);
```

## Core Concepts {#core-concepts}

### Which sender will recipients see? {#send-boundary}

`$mailer->compose()` fills in `from` and `from_name`. Calling `from()` replaces the sender in
both the visible message and the SMTP envelope. Use `replyTo()` to direct replies elsewhere
while keeping the sender. `Switon\Mail\Message::compose()` starts empty and requires an explicit `from()`.

### How do I send a report to a private list? {#message-model}

Pass multiple addresses to `bcc()`. With no `To` or `Cc`, the mailer writes `To: undisclosed-recipients:;`.
The mailer trims surrounding spaces and tabs from mailbox addresses. It submits each distinct address once, comparing addresses case-insensitively.
An address also listed in `To` or `Cc` remains visible.

```php
use Switon\Mail\Address;
use Switon\Mail\Attachment;

$report = $mailer->compose()
    ->bcc(new Address('ada@example.com'), new Address('sam@example.com'))
    ->replyTo(new Address('support@example.com'))
    ->subject('Weekly totals')
    ->text('See the attached CSV.')
    ->html('<p>See the attached <strong>CSV</strong>.</p>')
    ->attach(new Attachment('totals.csv', 'text/csv', "day,total\nMon,42\n"));

$mailer->send($report);
```

Pass raw bytes as the third argument to `Attachment`. The serializer builds the complete message in
memory, including Base64 attachments. Supply UTF-8 for the subject and display names. Text and HTML become two alternatives within the same message.

`to()`, `cc()`, `bcc()` and `attach()` append to the same mutable object. Start a new message
for each independent send, especially inside loops. Subject and body are optional.

### When do events fire? {#events}

The default mailer checks for at least one recipient before dispatching any event.
Events live in `Switon\Mail\Event`.

| Event | When it fires |
| --- | --- |
| `MailSending` | Before serialization and pool acquisition |
| `MailFailed` | When preparing or submitting the message throws |
| `MailSent` | After the SMTP submission succeeds |

A `MailSending` listener can interrupt the send. A `MailSent` listener can throw after acceptance.
Neither listener failure triggers `MailFailed`. The two result events expose `elapsed` in seconds.
`MailFailed::$exception` holds the original failure.

### Which failures should I catch? {#failures}

Within `Switon\Mail\Exception`, catch `InvalidMessageException` for missing addresses or invalid
header fields. Catch `DeliveryException` for SMTP errors. Its subclasses distinguish configuration,
connection, TLS, authentication and protocol failures. `MailException` covers both groups.
Pool and listener exceptions can propagate separately.

## Configuration {#configuration}

| Setting | Default | Meaning |
| --- | --- | --- |
| `host`, `from` | Supply both | SMTP host and sender address |
| `from_name` | `null` | Optional sender display name |
| `username`, `password` | Supply both | Use empty strings for a relay without AUTH |
| `port`, `encryption` | `587`, `starttls` | Upgrade with STARTTLS. Use `465` and `ssl` for implicit TLS, or `none` for plaintext |
| `timeout` | `10.0` | Seconds allowed for the SMTP transfer, including connection setup |
| `pool_size` | `1` | Maximum pooled connections for this mailer |
| `pool_timeout` | `1.0` | Seconds to wait for a pooled connection before submission |

### Option Discovery {#option-discovery}

Run this in the application to inspect the available settings.

```bash
bash bin/console config:options 'Switon\Mail\MailerInterface'
```

## Next {#next}

- [Design rationale](design.md#design-rationale) explains the envelope, MIME and pool.
- [FAQ](faq.md#mail-faq) covers missing headers, repeated recipients and retries.
