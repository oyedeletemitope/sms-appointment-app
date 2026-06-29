<h1>Add Appointment</h1>
<?= $this->Form->create($appointment) ?>
<fieldset>
    <?= $this->Form->control('customer_name') ?>
    <?= $this->Form->control('customer_phone') ?>
    <?= $this->Form->control('appointment_date', ['type' => 'datetime-local']) ?>
    <?= $this->Form->control('details', ['type' => 'textarea']) ?>
</fieldset>
<?= $this->Form->button(__('Submit')) ?>
<?= $this->Form->end() ?>