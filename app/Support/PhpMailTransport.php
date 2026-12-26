<?php

namespace App\Support;

use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;

/**
 * Sends with the PHP mail() function. Laravel no longer has this, but on many
 * shared hosts it is the only way that works without SMTP details.
 */
class PhpMailTransport extends AbstractTransport
{
    protected function doSend(SentMessage $message): void
    {
        [$headers, $body] = explode("\r\n\r\n", $message->toString(), 2);

        // mail() adds these two itself. A header can continue on indented lines.
        $subject = '';
        $headers = preg_replace_callback('/^(To|Subject|Bcc): (.*(?:\r\n[ \t].*)*)(?:\r\n|\z)/mi', function ($match) use (&$subject) {
            if (strtolower($match[1]) === 'subject') {
                $subject = $match[2];
            }
            return '';
        }, $headers);

        $to = implode(', ', array_map(fn ($address) => $address->getEncodedAddress(), $message->getEnvelope()->getRecipients()));

        if (! @mail($to, $subject, str_replace("\r\n", PHP_EOL, $body), rtrim($headers))) {
            throw new TransportException('The PHP mail() function could not send the message.');
        }
    }

    public function __toString(): string
    {
        return 'mail://default';
    }
}
