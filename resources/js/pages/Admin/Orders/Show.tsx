import { PlaceholderPattern } from '@/components/ui/placeholder-pattern';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/react';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Order Details',
        href: '/orders',
    },
];

export default function Show({ order }) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Order #${order.id}`} />

            <div className="p-3">
                <h2 className="text-xl font-bold mb-4">Order Details</h2>

                <p><strong>Order ID:</strong> {order.id}</p>
                <p><strong>Status:</strong> {order.status}</p>
                <p><strong>Total Amount:</strong> ₹{order.total_amount}</p>

                <h3 className="text-lg font-semibold mt-6 mb-2">Payment</h3>
                {order.payment ? (
                    <div className="mb-4">
                        <p><strong>Method:</strong> {order.payment.payment_method}</p>
                        <p><strong>Status:</strong> {order.payment.status}</p>
                        <p><strong>Transaction ID:</strong> {order.payment.transaction_id}</p>
                        <p><strong>Paid At:</strong> {order.payment.paid_at ?? 'N/A'}</p>
                    </div>
                ) : (
                    <p>No payment record found.</p>
                )}

                <h3 className="text-lg font-semibold mt-6 mb-2">Items</h3>
                {order.items.length > 0 ? (
                    <table className="table-auto w-full border">
                        <thead>
                            <tr className="bg-gray-200">
                                <th className="p-2 border">Product</th>
                                <th className="p-2 border">Quantity</th>
                                <th className="p-2 border">Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            {order.items.map((item) => (
                                <tr key={item.id}>
                                    <td className="p-2 border">{item.product?.name}</td>
                                    <td className="p-2 border">{item.quantity}</td>
                                    <td className="p-2 border">₹{item.price}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                ) : (
                    <p>No items in this order.</p>
                )}
            </div>
        </AppLayout>
    );
}

