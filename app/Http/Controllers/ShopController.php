<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShopController extends Controller
{
    // Mock Products Data
    private array $products = [
        1 => ['id' => 1, 'name' => 'Wireless Headphones', 'price' => 1500000, 'category' => 'Electronics', 'description' => 'High quality wireless noise canceling headphones.', 'image' => 'https://via.placeholder.com/300x200?text=Headphones'],
        2 => ['id' => 2, 'name' => 'Mechanical Keyboard', 'price' => 850000, 'category' => 'Electronics', 'description' => 'RGB mechanical keyboard with tactile brown switches.', 'image' => 'https://via.placeholder.com/300x200?text=Keyboard'],
        3 => ['id' => 3, 'name' => 'Ergonomic Mouse', 'price' => 450000, 'category' => 'Electronics', 'description' => 'Comfortable wireless mouse designed for long working hours.', 'image' => 'https://via.placeholder.com/300x200?text=Mouse'],
        4 => ['id' => 4, 'name' => 'Canvas Backpack', 'price' => 350000, 'category' => 'Fashion', 'description' => 'Durable water-resistant backpack for everyday use.', 'image' => 'https://via.placeholder.com/300x200?text=Backpack'],
    ];

    // 1. Index Page + Search
    public function index(Request $request)
    {
        $search = $request->query('q');
        $products = collect($this->products);

        if ($search) {
            $products = $products->filter(function ($product) use ($search) {
                return stripos($product['name'], $search) !== false || stripos($product['category'], $search) !== false;
            });
        }

        return view('shop.index', [
            'products' => $products,
            'search' => $search
        ]);
    }

    // 2. Product Detail Page
    public function show($id)
    {
        if (!isset($this->products[$id])) {
            abort(404);
        }

        return view('shop.show', ['product' => $this->products[$id]]);
    }

    // 3. Cart Page
    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('shop.cart', ['cart' => $cart]);
    }

    // 4. Add to Cart
    public function addToCart(Request $request, $id)
    {
        if (!isset($this->products[$id])) {
            return redirect()->back();
        }

        $cart = session()->get('cart', []);
        $qty = (int) $request->input('quantity', 1);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $qty;
        } else {
            $cart[$id] = [
                'id' => $this->products[$id]['id'],
                'name' => $this->products[$id]['name'],
                'price' => $this->products[$id]['price'],
                'image' => $this->products[$id]['image'],
                'quantity' => $qty
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Item added to cart!');
    }

    // 5. Increase / Decrease Quantity in Cart
    public function updateCart(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        $action = $request->input('action');

        if (isset($cart[$id])) {
            if ($action === 'increase') {
                $cart[$id]['quantity']++;
            } elseif ($action === 'decrease') {
                $cart[$id]['quantity']--;
                if ($cart[$id]['quantity'] <= 0) {
                    unset($cart[$id]);
                }
            }
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index');
    }

    // 6. Checkout Page
    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('products.index');
        }

        return view('shop.checkout', ['cart' => $cart]);
    }

    // 7. Process Checkout -> Save to Mock Transactions
    public function processCheckout(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('products.index');
        }

        $subtotal = array_reduce($cart, fn ($total, $item) => $total + ($item['price'] * $item['quantity']), 0);
        $shippingCost = (int) $request->input('shipping_cost', 20000);

        $transactionId = 'TRX-' . strtoupper(uniqid());
        $transaction = [
            'id' => $transactionId,
            'date' => date('Y-m-d H:i:s'),
            'customer' => [
                'name' => $request->input('name'),
                'address' => $request->input('address'),
                'courier' => $request->input('courier'),
                'payment_method' => $request->input('payment_method'),
            ],
            'items' => $cart,
            'shipping_cost' => $shippingCost,
            'total' => $subtotal + $shippingCost,
        ];

        // Save to Session Transactions array
        $transactions = session()->get('transactions', []);
        $transactions[$transactionId] = $transaction;
        session()->put('transactions', $transactions);

        // Clear Cart
        session()->forget('cart');

        return redirect()->route('transactions.show', $transactionId)->with('success', 'Transaction successful!');
    }

    // 8. Transaction Detail Page
    public function transactionDetail($id)
    {
        $transactions = session()->get('transactions', []);
        if (!isset($transactions[$id])) {
            abort(404);
        }

        return view('shop.transaction-detail', ['transaction' => $transactions[$id]]);
    }

    // 9. Transaction History Page
    public function transactions()
    {
        $transactions = session()->get('transactions', []);
        return view('shop.transactions', ['transactions' => $transactions]);
    }
}
