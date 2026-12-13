<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::id()) {
            return redirect()->route('login');
        }

        $usertype = Auth()->user()->usertype;
        $userId = Auth::id();

        if ($usertype == 'distributor') {
            return view('distributor_panel.dashboard', [
                'userId' => $userId,
            ]);
        }

        if ($usertype == 'admin') {
            $year = (int) $request->input('year', date('Y'));

            // Financial KPIs
            $totalPurchases = (float) DB::table('purchases')->whereNull('deleted_at')->sum('grand_total');
            $totalLocalSales = (float) DB::table('local_sales')->sum('net_amount');
            $totalRecoveries = (float) DB::table('customer_recoveries')->sum('amount_paid');
            $totalExpenses = (float) DB::table('add_expenses')->whereNull('deleted_at')->sum('amount');

            // Entity & Invoice Counts
            $customersCount = (int) DB::table('customers')->whereNull('deleted_at')->count();
            $vendorsCount = (int) DB::table('vendors')->whereNull('deleted_at')->count();
            $productsCount = (int) DB::table('products')->whereNull('deleted_at')->count();
            $salesInvoicesCount = (int) DB::table('local_sales')->count();

            // Monthly Sales & Purchases for selected year (Jan-Dec)
            $monthlySalesRaw = DB::table('local_sales')
                ->selectRaw('MONTH(Date) as m, SUM(net_amount) as total')
                ->whereYear('Date', $year)
                ->groupBy('m')
                ->pluck('total', 'm')
                ->toArray();

            $monthlyPurchasesRaw = DB::table('purchases')
                ->selectRaw('MONTH(created_at) as m, SUM(grand_total) as total')
                ->whereNull('deleted_at')
                ->whereYear('created_at', $year)
                ->groupBy('m')
                ->pluck('total', 'm')
                ->toArray();

            $monthlySales = [];
            $monthlyPurchases = [];
            for ($m = 1; $m <= 12; $m++) {
                $monthlySales[] = round((float) ($monthlySalesRaw[$m] ?? 0), 2);
                $monthlyPurchases[] = round((float) ($monthlyPurchasesRaw[$m] ?? 0), 2);
            }

            // Recent 5 Local Sales
            $recentSales = DB::table('local_sales')
                ->select('invoice_number', 'Date', 'customer_shopname', 'Saleman', 'net_amount')
                ->orderByDesc('id')
                ->limit(5)
                ->get();

            // Recent 5 Customer Recoveries
            $recentRecoveries = DB::table('customer_recoveries as cr')
                ->leftJoin('customers as c', 'c.id', '=', 'cr.customer_ledger_id')
                ->select('cr.date', 'cr.salesman', 'cr.amount_paid', 'cr.remarks', 'c.customer_name', 'c.shop_name')
                ->orderByDesc('cr.id')
                ->limit(5)
                ->get();

            // Top 5 Selling Products (from local_sales JSON items)
            $productCounts = [];
            $salesItems = DB::table('local_sales')
                ->select('item', 'carton_qty')
                ->whereYear('Date', $year)
                ->get();

            foreach ($salesItems as $row) {
                $items = json_decode($row->item, true);
                $qtys = json_decode($row->carton_qty, true);
                if (!is_array($items)) continue;
                foreach ($items as $idx => $name) {
                    $name = trim((string) $name);
                    if ($name === '') continue;
                    $qty = is_array($qtys) && isset($qtys[$idx]) ? (float) $qtys[$idx] : 1;
                    $productCounts[$name] = ($productCounts[$name] ?? 0) + ($qty > 0 ? $qty : 1);
                }
            }
            arsort($productCounts);
            $topProducts = collect(array_slice($productCounts, 0, 5, true))
                ->map(fn($qty, $name) => ['name' => $name, 'qty' => $qty])
                ->values();

            // Top 5 Customers by Sales
            $topCustomers = DB::table('local_sales')
                ->select('customer_shopname', DB::raw('COUNT(*) as invoices'), DB::raw('SUM(net_amount) as total_sales'))
                ->whereYear('Date', $year)
                ->whereNotNull('customer_shopname')
                ->groupBy('customer_shopname')
                ->orderByDesc('total_sales')
                ->limit(5)
                ->get();

            $availableYears = range((int) date('Y'), max(2023, (int) date('Y') - 4));

            return view('admin_panel.dashboard', compact(
                'userId',
                'year',
                'availableYears',
                'totalPurchases',
                'totalLocalSales',
                'totalRecoveries',
                'totalExpenses',
                'customersCount',
                'vendorsCount',
                'productsCount',
                'salesInvoicesCount',
                'monthlySales',
                'monthlyPurchases',
                'recentSales',
                'recentRecoveries',
                'topProducts',
                'topCustomers'
            ));
        }

        if ($usertype == 'salesman') {
            return view('salesman_panel.dashboard', [
                'userId' => $userId,
            ]);
        }

        return redirect()->back();
    }
}
