<?php

namespace App\View\Composers;

use App\Models\ApprovalRequest;
use App\Models\DyeOrder;
use App\Models\Organization;
use App\Models\Product;
use App\Models\ProductionOrder;
use App\Models\Purchase;
use App\Models\QualityInspection;
use App\Models\StoreRequisition;
use App\Models\TransportTrip;
use App\Models\WashOrder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class SidebarComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        // Cache badges for 15 seconds to combine sub-millisecond page speed with real-time responsiveness
        $badges = Cache::remember('sidebar_dynamic_badges', 15, function () {
            $data = [
                'pending_requisitions' => 0,
                'pending_purchases' => 0,
                'pending_approvals' => 0,
                'low_stock' => 0,
                'active_production' => 0,
                'pending_qc' => 0,
                'active_trips' => 0,
                'active_washing' => 0,
                'active_dyeing' => 0,
            ];

            try {
                if (Schema::hasTable('store_requisitions')) {
                    $data['pending_requisitions'] = StoreRequisition::whereIn('status', ['submitted', 'pending_approval', 'pending'])->count();
                }
                if (Schema::hasTable('purchases')) {
                    $data['pending_purchases'] = Purchase::whereIn('status', ['pending', 'ordered'])->count();
                }
                if (Schema::hasTable('approval_requests')) {
                    $data['pending_approvals'] = ApprovalRequest::where('status', 'pending')->count();
                }
                if (Schema::hasTable('products') && Schema::hasTable('inventories')) {
                    $data['low_stock'] = Product::whereRaw('(SELECT COALESCE(SUM(quantity), 0) FROM inventories WHERE inventories.product_id = products.id) <= products.reorder_level')->count();
                }
                if (Schema::hasTable('production_orders')) {
                    $data['active_production'] = ProductionOrder::whereIn('status', ['in_production', 'material_issued'])->count();
                }
                if (Schema::hasTable('quality_inspections')) {
                    $data['pending_qc'] = QualityInspection::where('status', 'pending')->count();
                }
                if (Schema::hasTable('transport_trips')) {
                    $data['active_trips'] = TransportTrip::whereIn('status', ['dispatched', 'in_transit'])->count();
                }
                if (Schema::hasTable('wash_orders')) {
                    $data['active_washing'] = WashOrder::whereIn('status', ['planned', 'in_progress', 'qc_pending'])->count();
                }
                if (Schema::hasTable('dye_orders')) {
                    $data['active_dyeing'] = DyeOrder::whereIn('status', ['planned', 'in_progress', 'shade_pending'])->count();
                }
            } catch (\Throwable $e) {
                // Graceful fallback on unexpected schema state
            }

            return $data;
        });

        $org = Cache::remember('active_organization_branding_data', 10, function () {
            try {
                $organization = Organization::first();
                if (!$organization) {
                    return [
                        'name' => 'JMCL',
                        'tagline' => 'Jeans Manufacturing Company',
                        'sub_title' => 'Executive Analytics & Industrial Business Intelligence',
                        'address' => 'Jeans Manufacturing Company Ltd. • Joydebpur Complex, Dhaka',
                        'currency' => 'BDT',
                        'currency_symbol' => '৳',
                        'email' => 'admin@jmcl.com',
                        'phone' => '+880 1700-000000',
                        'logo' => null,
                    ];
                }
                return [
                    'name' => $organization->name ?? 'JMCL',
                    'tagline' => $organization->tagline ?? 'Jeans Manufacturing Company',
                    'sub_title' => $organization->sub_title ?? 'Executive Analytics & Industrial Business Intelligence',
                    'address' => $organization->address ?? 'Jeans Manufacturing Company Ltd. • Joydebpur Complex, Dhaka',
                    'currency' => $organization->currency ?? 'BDT',
                    'currency_symbol' => $organization->currency_symbol ?? '৳',
                    'email' => $organization->email ?? 'admin@jmcl.com',
                    'phone' => $organization->phone ?? '+880 1700-000000',
                    'logo' => $organization->logo ? asset('storage/' . $organization->logo) : null,
                ];
            } catch (\Throwable $e) {
                return [
                    'name' => 'JMCL',
                    'tagline' => 'Jeans Manufacturing Company',
                    'sub_title' => 'Executive Analytics & Industrial Business Intelligence',
                    'address' => 'Jeans Manufacturing Company Ltd. • Joydebpur Complex, Dhaka',
                    'currency' => 'BDT',
                    'currency_symbol' => '৳',
                    'email' => 'admin@jmcl.com',
                    'phone' => '+880 1700-000000',
                    'logo' => null,
                ];
            }
        });

        $view->with('sidebarBadges', $badges);
        $view->with('sidebarOrg', $org);
        $view->with('org', $org);
    }
}
