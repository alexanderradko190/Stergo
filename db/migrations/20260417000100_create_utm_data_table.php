<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateUtmDataTable extends AbstractMigration
{
    public function change(): void
    {
        if ($this->hasTable('utm_data')) {
            return;
        }

        $this->table('utm_data')
            ->addColumn('source', 'string', ['null' => false, 'limit' => 255])
            ->addColumn('medium', 'string', ['null' => false, 'limit' => 255])
            ->addColumn('campaign', 'string', ['null' => false, 'limit' => 255])
            ->addColumn('content', 'string', ['null' => true, 'limit' => 255])
            ->addColumn('term', 'string', ['null' => true, 'limit' => 255])
            ->create();
    }
}
