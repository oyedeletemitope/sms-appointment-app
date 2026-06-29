<?php

declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateAppointments extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('appointments');
        $table->addColumn('customer_name', 'string', ['limit' => 255])
            ->addColumn('customer_phone', 'string', ['limit' => 20])
            ->addColumn('appointment_date', 'datetime')
            ->addColumn('details', 'text', ['null' => true])
            ->addColumn('created', 'datetime')
            ->addColumn('modified', 'datetime')
            ->create();
    }
}
