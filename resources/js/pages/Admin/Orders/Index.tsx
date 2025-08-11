import { PlaceholderPattern } from '@/components/ui/placeholder-pattern';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/react';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Orders',
        href: '/orders',
    },
];

export default function Index({orders, filters}) {

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Customer Orders" />
            <div className='p-3'>
                <form method="GET" className="mb-4 flex gap-2">
                        <input type="text" name="vendor_id" placeholder="Vendor ID" defaultValue={filters.vendor_id} className="border p-1" />
                        <input type="text" name="customer_id" placeholder="Customer ID" defaultValue={filters.customer_id} className="border p-1" />
                        <select name="status" defaultValue={filters.status} className="border p-1">
                            <option value="">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="paid">Paid</option>
                        </select>
                        <button type="submit" className="btn btn-primary">Filter</button>
                    </form>
                <div className="flex items-center justify-between mb-4">
                     
                    <table table-auto w-full border>
                        <thead>
                            <tr>
                                <th className="px-4 py-2">ID</th>
                                <th className="px-4 py-2">First Name</th>
                                <th className="px-4 py-2">Email</th>
                                <th className="px-4 py-2">address</th>
                                <th className="px-4 py-2">city</th>
                                <th className="px-4 py-2">state</th>
                                <th className="px-4 py-2">zip</th>
                                <th className="px-4 py-2">total</th>
                                <th className="px-4 py-2">status</th>
                                <th className="px-4 py-2">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            {
                                orders.length === 0 ? (
                                    <tr>
                                        <td colSpan={4} className="text-center py-4">
                                            <p className="w-1/2 mx-auto" > no orders found </p>
                                        </td>
                                    </tr>
                                ) : (
                                    orders.map((order) => (
                                        <tr key={order.id}>
                                            <td className="px-4 py-2">{order.id}</td>
                                            <td className="px-4 py-2">{ order.firstname}</td>
                                            <td className="px-4 py-2">{ order.email}</td>
                                            <td className="px-4 py-2">{ order.address}</td>
                                            <td className="px-4 py-2">{ order.city}</td>
                                            <td className="px-4 py-2">{ order.state}</td>
                                            <td className="px-4 py-2">{ order.zip}</td>
                                            <td className="px-4 py-2">{ order.total}</td>
                                            <td className="px-4 py-2">{ order.status}</td>
                                            <td className="px-4 py-2">
                                                <Link href={route('orders.show', order.id)} className="btn btn-danger ml-2">Order Detail</Link>
                                            </td>
                                        </tr>
                                    ))     
                                )
                            }
                           
                        </tbody>
                    </table>
                </div>
            </div>
        </AppLayout>
    );
}
