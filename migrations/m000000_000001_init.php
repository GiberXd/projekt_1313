<?php
use yii\db\Migration;

class m000000_000001_init extends Migration
{
    public function safeUp()
    {
        $this->createTable('user', [
            'id' => $this->primaryKey(),
            'username' => $this->string(50)->notNull()->unique(),
            'name' => $this->string(255)->null(),
            'password_hash' => $this->string(255)->notNull(),
            'auth_key' => $this->string(32),
            'role' => $this->string(20)->defaultValue('viewer'),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createTable('product', [
            'id' => $this->primaryKey(),
            'sku' => $this->string(50)->notNull()->unique(),
            'name' => $this->string(255)->notNull(),
            'price' => $this->decimal(10,2)->defaultValue(0),
            'unit' => $this->string(10)->defaultValue('шт'),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createTable('stock', [
            'id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'quantity' => $this->integer()->defaultValue(0),
        ]);
        $this->addForeignKey('fk_stock_product', 'stock', 'product_id', 'product', 'id', 'CASCADE');

        $this->createTable('incoming', [
            'id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'quantity' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'created_at' => $this->dateTime()->notNull(),
        ]);
        $this->addForeignKey('fk_incoming_product', 'incoming', 'product_id', 'product', 'id', 'CASCADE');
        $this->addForeignKey('fk_incoming_user', 'incoming', 'user_id', 'user', 'id', 'CASCADE');

        $this->createTable('outgoing', [
            'id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'quantity' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'created_at' => $this->dateTime()->notNull(),
        ]);
        $this->addForeignKey('fk_outgoing_product', 'outgoing', 'product_id', 'product', 'id', 'CASCADE');
        $this->addForeignKey('fk_outgoing_user', 'outgoing', 'user_id', 'user', 'id', 'CASCADE');

        $this->createTable('action_log', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'action' => $this->string(50)->notNull(),
            'entity_type' => $this->string(50)->notNull(),
            'entity_id' => $this->integer()->null(),
            'details' => $this->text()->null(),
            'created_at' => $this->dateTime()->notNull(),
        ]);
        $this->addForeignKey('fk_log_user', 'action_log', 'user_id', 'user', 'id', 'CASCADE');

        $this->insert('user', [
            'username' => 'admin',
            'name' => 'Администратор',
            'password_hash' => Yii::$app->security->generatePasswordHash('123456'),
            'auth_key' => Yii::$app->security->generateRandomString(),
            'role' => 'admin',
        ]);

        $this->insert('user', [
            'username' => 'worker',
            'name' => 'Иван Петров',
            'password_hash' => Yii::$app->security->generatePasswordHash('123456'),
            'auth_key' => Yii::$app->security->generateRandomString(),
            'role' => 'worker',
        ]);

        $this->insert('user', [
            'username' => 'viewer',
            'name' => 'Мария Иванова',
            'password_hash' => Yii::$app->security->generatePasswordHash('123456'),
            'auth_key' => Yii::$app->security->generateRandomString(),
            'role' => 'viewer',
        ]);

        $this->insert('product', [
            'sku' => 'EL-001',
            'name' => 'Ноутбук Lenovo ThinkPad',
            'price' => 89990.00,
            'unit' => 'шт',
        ]);

        $this->insert('product', [
            'sku' => 'EL-002',
            'name' => 'Монитор Samsung 24"',
            'price' => 15990.00,
            'unit' => 'шт',
        ]);

        $this->insert('product', [
            'sku' => 'EL-003',
            'name' => 'Клавиатура Logitech',
            'price' => 3490.00,
            'unit' => 'шт',
        ]);

        $this->insert('stock', ['product_id' => 1, 'quantity' => 15]);
        $this->insert('stock', ['product_id' => 2, 'quantity' => 23]);
        $this->insert('stock', ['product_id' => 3, 'quantity' => 47]);
    }

    public function safeDown()
    {
        $this->dropTable('action_log');
        $this->dropTable('outgoing');
        $this->dropTable('incoming');
        $this->dropTable('stock');
        $this->dropTable('product');
        $this->dropTable('user');
    }
}