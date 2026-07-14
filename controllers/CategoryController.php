<?php
namespace Controllers;

use Core\Controller;
use Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $category = new Category();
        $categories = $category->all();

        return $this->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    public function detail($params)
    {
        $id = $params[0] ?? 0;
        $category = new Category();
        $data = $category->find($id);

        if (!$data) {
            return $this->json(['success' => false, 'message' => 'Category not found']);
        }

        $products = $category->getProducts($id);

        return $this->json([
            'success' => true,
            'data' => array_merge($data, ['products' => $products])
        ]);
    }

    public function create()
    {
        $data = [
            'name' => $this->request->post('name'),
            'slug' => generateSlug($this->request->post('name')),
            'description' => $this->request->post('description'),
            'status' => $this->request->post('status', 'active')
        ];

        $category = new Category();
        $id = $category->create($data);

        if ($id) {
            $this->json(['success' => true, 'message' => 'Category created', 'id' => $id]);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to create category']);
        }
    }
}