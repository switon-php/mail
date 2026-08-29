# Design Rationale {#design-rationale}

## Why keep two recipient lists? {#core-problem}

Suppose Ada appears in both `To` and `Cc`, and the archive mailbox appears in `Bcc`.
The SMTP server needs two recipient commands. The reader should see Ada in the roles the
author chose, with no mention of the archive mailbox.

`Mailer` walks `To`, `Cc` and `Bcc` in that order. It compares trimmed, lowercased addresses
and keeps the first spelling of each address after trimming. `Rfc822Serializer` builds the
visible headers independently, preserving `To` and `Cc`. For a Bcc-only message it supplies
`To: undisclosed-recipients:;`. This distinction also explains why adding a custom `Bcc`
header cannot create a recipient.

## Why can I set both text and HTML? {#core-choice}

The two bodies are alternatives for one reader. Attachments belong to the message as a whole.
The serializer nests `multipart/alternative` inside `multipart/mixed` when both are needed.
A mail reader can select the body it supports and still offer the same attachments.

The connection receives the serialized MIME message. During SMTP `DATA`, cURL doubles
leading dots once. A custom transport that writes SMTP directly must handle that step itself.

## When does sending occupy a connection? {#trade-off}

The mailer serializes the message before borrowing a connection. A large attachment costs
memory and encoding time without occupying a pool slot during that work. The pool guard returns
the connection when the delivery call unwinds. A slow `MailSent` listener therefore runs after
the connection is released. The pooled cURL handle releases its reference to the payload after each attempt, including failed transfers.

## What does success mean? {#deliberate-simplicity}

The last outcome the mailer can observe is SMTP acceptance. A listener may fail while recording
that outcome, and the relay may later report a bounce. Neither case reverses acceptance.
The caller decides how to record, investigate or retry a submission.

## See also {#see-also}

- [Guide](README.md#mail-package)
- [FAQ](faq.md#mail-faq)
