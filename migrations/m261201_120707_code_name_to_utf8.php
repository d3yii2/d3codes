<?php

use yii\db\Migration;

/**
 * d3codes_code.name as utf8mb3, VARCHAR(50), nullable (moved here from d3labels m261030_212527_d3yii2_d3labels_code_name_to_utf8,
 * which failed in projects without d3codes: the table belongs to this module). Re-running it is harmless.
 */
class m261201_120707_code_name_to_utf8 extends Migration
{
    public function safeUp()
    {
        $this->execute('
            ALTER TABLE `d3codes_code`
              CHANGE `name` `name` VARCHAR(50) CHARSET utf8mb3 NULL
        ');
    }

    public function safeDown()
    {
        echo "m261201_120707_code_name_to_utf8 cannot be reverted.\n";
        return false;
    }
}
