<?php
namespace Controllers;

use Core\Controller;
use Core\Auth;
use Models\Wishlist;
use Models\Product;

class WishlistController extends Controller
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
        $items = $this->db->prepare("SELECT w.*, p.name, p.slug, p.thumbnail, p.price, p.discount,
                                    (SELECT AVG(rating) FROM reviews WHERE product_id = p.id AND status = 'approved') as rating
                                    FROM wishlists w 
                                    JOIN products p ON p.id = w.product_id 
                                    WHERE w.user_id = ? AND p.status = 'active'
                                    ORDER BY w.created_at DESC")
            ->execute([$this->auth->id()])
            ->fetchAll();

        return $this->render('wishlist/index', [
            'items' => $items
        ]);
    }

    public function add()
    {
        $productId = $this->request->post('product_id');

        // Check if product exists
        $product = new Product();
        $productData = $product->find($productId);

        if (!$productData || $productData['status'] != 'active') {
            $this->json(['success' => false, 'message' => 'Product not found']);
        }

        // Check if already in wishlist
        $exists = $this->db->prepare("SELECT * FROM wishlists WHERE user_id = ? AND product_id = ?")
            ->execute([$this->auth->id(), $productId])
            ->fetch();

        if ($exists) {
            $this->json(['success' => false, 'message' => 'Already in wishlist']);
        }

        $wishlist = new Wishlist();
        $result = $wishlist->create([
            'user_id' => $this->auth->id(),
            'product_id' => $productId
        ]);

        if ($result) {
            $this->json(['success' => true, 'message' => 'Added to wishlist']);
        } else {
            $this->json(['success' => false, 'message' => 'Add failed']);
        }
    }

    public function remove()
    {
        $id = $this->request->post('id');

        $wishlist = new Wishlist();
        $result = $wishlist->delete($id);

        if ($result) {
            $this->json(['success' => true, 'message' => 'Removed from wishlist']);
        } else {
            $this->json(['success' => false, 'message' => 'Remove failed']);
        }
    }
}