<?php

use yii\db\Migration;

class m261030_212527_d3yii2_d3labels_code_name_to_utf8  extends Migration {

    public function safeUp() { 
        $this->execute('
            ALTER TABLE `d3codes_code`
              CHANGE `name` `name` VARCHAR (50) CHARSET utf8mb3 NULL;
            
                    
        ');
    }

    public function safeDown() {
        echo "m261030_212527_d3yii2_d3labels_code_name_to_utf8 cannot be reverted.\n";
        return false;
    }
}
