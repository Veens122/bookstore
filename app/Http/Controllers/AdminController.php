<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookOrder;
use App\Models\BookTransaction;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //
    public function admin_dashboard()
    {
        return view('admin.index');
    }


    // public function __construct()
    // {
    //     $this->middleware('auth');
    //     $this->middleware('isAdmin');
    // }

    // public function admin_dashboard()
    // {
    //     $stats = [
    //         'total_books' => Book::count(),
    //         'total_users' => User::where('is_admin', false)->count(),
    //         'total_categories' => Category::count(), // Fixed class name
    //         'recent_books' => Book::with('category')
    //             ->latest()
    //             ->take(5)
    //             ->get(),
    //         'recent_users' => User::where('is_admin', false)
    //             ->latest()
    //             ->take(5)
    //             ->get(),
    //     ];

    //     return view('admin.dashboard', compact('stats'));
    // }

    // public function settings()
    // {
    //     return view('admin.settings');
    // }

    // public function updateSettings(Request $request)
    // {
    //     // Add your settings update logic here
    //     return back()->with('success', 'Settings updated successfully');
    // }

    // user list
    public function userList()
    {
        $users = User::with('user_profile')->where('role_as', '0')->latest()->paginate(10);
        return view('admin.user.user-list', compact('users'));
    }

    // to ban user
    public function banUser(User $user)
    {
        $user->active = 0;
        $user->save();
        return redirect()->back()->with('success', 'User banned successfully');
    }
    // to unban user



    // transaction
    public function transactions(Request $request)
    {
        $status = $request->get('status'); // 'to check if the status is success' or 'failed'

        $query = BookTransaction::with(['user', 'book']);

        if ($status === 'success') {
            $query->where('status', 'success');
        } elseif ($status === 'failed') {
            $query->where('status', 'failed');
        }

        $transactions = $query->latest()->paginate(10);

        return view('admin.transactions', compact('transactions', 'status'));
    }

    public function orderList(Request $request)
    {
        $status = $request->input('status'); // optional query param

        $query = BookOrder::with('user', 'book');

        if ($status && in_array($status, ['pending', 'approved', 'declined'])) {
            $query->where('order_status', $status);
        }

        $orders = $query->paginate(10);

        return view('admin.order.order_list', compact('orders', 'status'));
    }


    // Order status update

    public function updateStatus(Request $request, $id)
    {
        // Find the order by ID
        $order = BookOrder::find($id);

        // Check if the order exists
        if ($order) {
            // Update the order status
            $order->order_status = $request->input('order_status');
            $order->save();

            // Redirect to the updated order's route, passing the 'id' parameter
            return redirect()->route('admin.order.order_list')
                ->with('success', 'Order status updated successfully!');
        } else {
            return redirect()->back()->with('error', 'Order not found');
        }
    }
}
