<?php
namespace Controllers;

use Core\Controller;
use Core\Auth;
use Core\Validator;
use Models\Order;
use Models\OrderItem;
use Models\Payment;
use Models\Cart;
use Models\CartItem;
use Models\ShippingAddress;

class CheckoutController extends Controller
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

    public function index()
    {
        // Get cart items
        $cartData = $this->getCart();
        if (!$cartData) {
            $this->redirect('/cart');
        }

        $items = $this->db->prepare("SELECT ci.*, p.name, p.thumbnail, p.price as product_price,
                                    pv.size, pv.color, pv.stock as variant_stock
                                    FROM cart_items ci 
                                    JOIN products p ON p.id = ci.product_id 
                                    LEFT JOIN product_variants pv ON pv.id = ci.variant_id 
                                    WHERE ci.cart_id = ?")
            ->execute([$cartData['id']])
            ->fetchAll();

        if (empty($items)) {
            $this->redirect('/cart');
        }

        // Calculate totals
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $shippingCost = 25000; // Default shipping cost
        $discount = 0;
        $grandTotal = $subtotal + $shippingCost - $discount;

        // Get addresses
        $addresses = $this->db->prepare("SELECT * FROM shipping_addresses WHERE user_id = ?")
            ->execute([$this->auth->id()])
            ->fetchAll();

        return $this->render('checkout/index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'shippingCost' => $shippingCost,
            'discount' => $discount,
            'grandTotal' => $grandTotal,
            'addresses' => $addresses
        ]);
    }

    public function process()
    {
        // Validate
        $validator = new Validator();
        $rules = [
            'address_id' => 'required|numeric',
            'payment_method' => 'required',
            'courier' => 'required'
        ];

        if (!$validator->validate($_POST, $rules)) {
            $this->json(['success' => false, 'errors' => $validator->errors()]);
        }

        // Get cart
        $cartData = $this->getCart();
        if (!$cartData) {
            $this->json(['success' => false, 'message' => 'Cart is empty']);
        }

        $items = $this->db->prepare("SELECT ci.*, p.price as product_price, p.stock as product_stock
                                    FROM cart_items ci 
                                    JOIN products p ON p.id = ci.product_id 
                                    WHERE ci.cart_id = ?")
            ->execute([$cartData['id']])
            ->fetchAll();

        if (empty($items)) {
            $this->json(['success' => false, 'message' => 'Cart is empty']);
        }

        // Check stock
        foreach ($items as $item) {
            if ($item['quantity'] > $item['product_stock']) {
                $this->json(['success' => false, 'message' => 'Insufficient stock for some products']);
            }
        }

        // Calculate totals
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $shippingCost = (int) $this->request->post('shipping_cost', 25000);
        $discount = (int) $this->request->post('discount', 0);
        $grandTotal = $subtotal + $shippingCost - $discount;

        // Start transaction
        $this->db->beginTransaction();

        try {
            // Create order
            $order = new Order();
            $invoiceNumber = generateInvoiceNumber();

            $orderData = [
                'user_id' => $this->auth->id(),
                'invoice_number' => $invoiceNumber,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping_cost' => $shippingCost,
                'grand_total' => $grandTotal,
                'payment_status' => 'pending',
                'order_status' => 'pending',
                'note' => $this->request->post('note')
            ];

            $orderId = $order->create($orderData);

            if (!$orderId) {
                throw new \Exception('Failed to create order');
            }

            // Create order items
            $orderItem = new OrderItem();
            foreach ($items as $item) {
                $orderItem->create([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'variant_id' => $item['variant_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity']
                ]);

                // Update product stock
                $this->db->prepare("UPDATE products SET stock = stock - ? WHERE id = ?")
                    ->execute([$item['quantity'], $item['product_id']]);
            }

            // Create payment
            $payment = new Payment();
            $paymentData = [
                'order_id' => $orderId,
                'payment_method' => $this->request->post('payment_method'),
                'status' => 'pending'
            ];

            // Handle payment proof upload
            if (isset($_FILES['proof_image']) && $_FILES['proof_image']['error'] === UPLOAD_ERR_OK) {
                $upload = new \Core\Upload();
                $result = $upload->upload($_FILES['proof_image'], 'payments');
                if ($result) {
                    $paymentData['proof_image'] = $result['path'];
                    $paymentData['status'] = 'waiting_verification';
                }
            }

            $paymentId = $payment->create($paymentData);

            // Clear cart
            $this->db->prepare("DELETE FROM cart_items WHERE cart_id = ?")
                ->execute([$cartData['id']]);

            $this->db->commit();

            $this->json([
                'success' => true,
                'message' => 'Order created successfully',
                'order_id' => $orderId,
                'invoice_number' => $invoiceNumber
            ]);

        } catch (\Exception $e) {
            $this->db->rollback();
            $this->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    protected function getCart()
    {
        $stmt = $this->db->prepare("SELECT * FROM carts WHERE user_id = ?");
        $stmt->execute([$this->auth->id()]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}