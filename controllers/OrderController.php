<?php
namespace Controllers;

use Core\Controller;
use Core\Auth;
use Models\Order;
use Models\OrderItem;

class OrderController extends Controller
{
    protected $auth;

    public function __construct()
    {
        parent::__construct();
        $this->auth = new Auth();

        if (!$this->auth->check()) {
            $this->redirect('/auth/login');
        }
    }

    public function history()
    {
        $orders = $this->db->prepare("SELECT o.*, COUNT(oi.id) as item_count 
                                     FROM orders o 
                                     LEFT JOIN order_items oi ON oi.order_id = o.id 
                                     WHERE o.user_id = ? 
                                     GROUP BY o.id 
                                     ORDER BY o.created_at DESC")
            ->execute([$this->auth->id()])
            ->fetchAll();

        return $this->render('orders/history', [
            'orders' => $orders
        ]);
    }

    public function detail($request, $response, $params)
    {
        $id = $params[0] ?? 0;
        $order = new Order();
        $data = $order->find($id);

        if (!$data || $data['user_id'] != $this->auth->id()) {
            $this->redirect('/orders');
        }

        $items = $order->getItems($id);
        $payment = $order->getPayment($id);
        $shipment = $order->getShipment($id);

        return $this->render('orders/detail', [
            'order' => $data,
            'items' => $items,
            'payment' => $payment,
            'shipment' => $shipment
        ]);
    }

    public function cancel($request, $response, $params)
    {
        $id = $params[0] ?? 0;
        $order = new Order();
        $data = $order->find($id);

        if (!$data || $data['user_id'] != $this->auth->id()) {
            $this->json(['success' => false, 'message' => 'Order not found']);
        }

        if ($data['order_status'] != 'pending' && $data['order_status'] != 'waiting_payment') {
            $this->json(['success' => false, 'message' => 'Cannot cancel this order']);
        }

        $result = $order->update($id, ['order_status' => 'cancelled']);

        if ($result) {
            $this->json(['success' => true, 'message' => 'Order cancelled']);
        } else {
            $this->json(['success' => false, 'message' => 'Cancel failed']);
        }
    }
}