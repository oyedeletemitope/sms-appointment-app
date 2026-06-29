<h1>Appointments</h1>
<?= $this->Html->link('Add New Appointment', ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
<table>
    <thead>
        <tr>
            <th>Customer Name</th>
            <th>Phone</th>
            <th>Appointment Date</th>
            <th>Details</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($appointments as $appointment): ?>
            <tr>
                <td><?= h($appointment->customer_name) ?></td>
                <td><?= h($appointment->customer_phone) ?></td>
                <td><?= h($appointment->appointment_date) ?></td>
                <td><?= h($appointment->details) ?></td>
                <td>
                    <?php
                    $now = new \DateTime();  // Get the current date and time
                    $appointmentDate = new \DateTime($appointment->appointment_date);  // Appointment date

                    // Calculate the difference between the current date and appointment date
                    $diff = $appointmentDate->diff($now);

                    // Initialize the button class based on the date difference
                    if ($diff->invert == 1) {
                        // Appointment is in the future
                        if ($diff->days <= 1) {
                            $buttonClass = 'btn-warning'; // Warning if within 1 day
                        } else {
                            $buttonClass = 'btn-success'; // Success if more than 1 day away
                        }
                    } else {
                        $buttonClass = 'btn-danger';  // Danger for overdue or today
                    }

                    // Output the button with the appropriate class and data attribute
                    echo $this->Form->postLink(
                        'Send Reminder',
                        ['action' => 'sendReminder', $appointment->id],
                        [
                            'confirm' => 'Are you sure you want to send a reminder?',
                            'class' => "btn reminder-button $buttonClass",  // Dynamic button class
                            'data-appointment-date' => $appointment->appointment_date // Data attribute for JS
                        ]
                    );
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>