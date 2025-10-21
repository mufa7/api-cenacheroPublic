<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

#[AsCommand(name: 'app:test-email')]
class TestEmailCommand extends Command
{
    public function __construct(private readonly MailerInterface $mailer)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $email = (new Email())
            ->from('soporte@cenacherorevista.es')
            ->to('pedrorubeninstituto@gmail.com')
            ->subject('Prueba de correo desde Symfony')
            ->text('Este es un correo de prueba enviado desde el backend.');

        $this->mailer->send($email);

        $output->writeln('✅ Correo enviado correctamente.');
        return Command::SUCCESS;
    }
}
