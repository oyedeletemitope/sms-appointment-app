<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\TwilioService;

/**
 * Appointments Controller
 *
 * @property \App\Model\Table\AppointmentsTable $Appointments
 */
class AppointmentsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Appointments->find();
        $appointments = $this->paginate($query);

        $this->set(compact('appointments'));
    }

    /**
     * View method
     *
     * @param string|null $id Appointment id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $appointment = $this->Appointments->get($id, contain: []);
        $this->set(compact('appointment'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $appointment = $this->Appointments->newEmptyEntity();
        if ($this->request->is('post')) {
            $appointment = $this->Appointments->patchEntity($appointment, $this->request->getData());
            if ($this->Appointments->save($appointment)) {
                $this->Flash->success(__('The appointment has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The appointment could not be saved. Please, try again.'));
        }
        $this->set(compact('appointment'));
    }


    public function sendReminder($id = null)
    {
        $this->request->allowMethod(['post']);
        $appointment = $this->Appointments->get($id);

        $twilioService = new TwilioService();
        $message = "Reminder: You have an appointment on " . $appointment->appointment_date->format('Y-m-d H:i');

        try {
            $twilioService->sendSMS($appointment->customer_phone, $message);
            $this->Flash->success(__('Reminder sent successfully.'));
        } catch (\Exception $e) {
            $this->Flash->error(__('Failed to send reminder: ') . $e->getMessage());
        }

        return $this->redirect(['action' => 'index']);
    }
}
