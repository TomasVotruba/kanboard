<?php

namespace Kanboard\ServiceProvider;

use Kanboard\Core\Mail\Client as EmailClient;
use Pimple\Container;
use Pimple\ServiceProviderInterface;

/**
 * Mail Provider
 *
 * @package Kanboard\ServiceProvider
 * @author  Frederic Guillot
 */
class MailProvider implements ServiceProviderInterface
{
    /**
     * Registers services on the given container.
     */
    public function register(Container $container)
    {
        $container['emailClient'] = function ($container): EmailClient {
            $mailer = new EmailClient($container);
            $mailer->setTransport('smtp', \Kanboard\Core\Mail\Transport\Smtp::class);
            $mailer->setTransport('sendmail', \Kanboard\Core\Mail\Transport\Sendmail::class);
            $mailer->setTransport('mail', \Kanboard\Core\Mail\Transport\Mail::class);
            return $mailer;
        };

        return $container;
    }
}
