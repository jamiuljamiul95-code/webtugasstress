<?php
namespace Controllers;

use Core\Controller;
use Core\Auth;
use Models\Cart;
use Models\CartItem;
use Models\Product;

class CartController extends Controller
{
    protected $auth;

    public function __construct()
    {
        parent::__construct();
        $this->auth = new Auth();
    }

    public function index()
    {
        if (!$this->auth->check()) {
            $this->redirect('/auth/login');
        }

        $cart = new Cart();
        $cartData = $this->getCart();

        return $this->render('cart/index', [
            'cart' => $cartData,
            'items' => $cartData ? $cart->getItems($cartData['id']) : []
        ]);
    }

    public function add()
    {
        if (!$this->auth->check()) {
            $this->json(['success' => false, 'message' => 'Please login first']);
        }

        $productId = $this->request->post('product_id');
        $variantId = $this->request->post('variant_id');
        $quantity = (int) $this->request->post('quantity', 1);

        // Check product stock
        $product = new Product();
        $productData = $product->find($productId);

        if (!$productData || $productData['status'] != 'active') {
            $this->json(['success' => false, 'message' => 'Product not available']);
        }

        // Get or create cart
        $cart = new Cart();
        $cartData = $this->getCart();

        if (!$cartData) {
            $cartId = $cart->create(['user_id' => $this->auth->id()]);
            $cartData = $cart->find($cartId);
        }

        // Add to cart
        $cartItem = new CartItem();
        $existing = $cartItem->where([
            'cart_id' => $cartData['id'],
            'product_id' => $productId,
            'variant_id' => $variantId
        ]);

        if ($existing) {
            // Update quantity
            $newQuantity = $existing[0]['quantity'] + $quantity;
            $cartItem->update($existing[0]['id'], ['quantity' => $newQuantity]);
        } else {
            // Insert new
            $cartItem->create([
                'cart_id' => $cartData['id'],
                'product_id' => $productId,
                'variant_id' => $variantId,
                'quantity' => $quantity,
                'price' => $productData['price']
            ]);
        }

        $this->json(['success' => true, 'message' => 'Product added to cart']);
    }

    public function update()
    {
        if (!$this->auth->check()) {
            $this->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $itemId = $this->request->post('item_id');
        $quantity = (int) $this->request->post('quantity');

        $cartItem = new CartItem();
        $result = $cartItem->update($itemId, ['quantity' => $quantity]);

        if ($result) {
            $this->json(['success' => true, 'message' => 'Cart updated']);
        } else {
            $this->json(['success' => false, 'message' => 'Update failed']);
        }
    }

    public function remove()
    {
        if (!$this->auth->check()) {
            $this->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $itemId = $this->request->post('item_id');
        $cartItem = new CartItem();
        $result = $cartItem->delete($itemId);

        if ($result) {
            $this->json(['success' => true, 'message' => 'Item removed from cart']);
        } else {
            $this->json(['success' => false, 'message' => 'Remove failed']);
        }
    }

    public function clear()
    {
        if (!$this->auth->check()) {
            $this->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $cartData = $this->getCart();
        if ($cartData) {
            $this->db->prepare("DELETE FROM cart_items WHERE cart_id = ?")->execute([$cartData['id']]);
        }

        $this->json(['success' => true, 'message' => 'Cart cleared']);
    }

    public function count()
    {
        if (!$this->auth->check()) {
            $this->json(['success' => false, 'count' => 0]);
        }

        $cartData = $this->getCart();
        if (!$cartData) {
            $this->json(['success' => true, 'count' => 0]);
        }

        $stmt = $this->db->prepare("SELECT SUM(quantity) as total FROM cart_items WHERE cart_id = ?");
        $stmt->execute([$cartData['id']]);
        $result = $stmt->fetch();

        $this->json(['success' => true, 'count' => (int) $result['total']]);
    }

    protected function getCart()
    {
        $stmt = $this->db->prepare("SELECT * FROM carts WHERE user_id = ?");
        $stmt->execute([$this->auth->id()]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}