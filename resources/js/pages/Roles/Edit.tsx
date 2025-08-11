import { PlaceholderPattern } from '@/components/ui/placeholder-pattern';
import { useMobileNavigation } from '@/hooks/use-mobile-navigation';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, useForm } from '@inertiajs/react';
import { permission } from 'process';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Role Edit',
        href: '/create',
    },
];

export default function Edit({role, role_permissions, permissions}) {
    const {data, setData, put, errors} = useForm({
        role_name: role.name || '',
        permissions: role_permissions || [],   
    });
    function handleCheckedData(permission_name, checked) {
        if (checked) {
            setData('permissions', [...data.permissions, permission_name]);
        } else {
            setData('permissions', data.permissions.filter((name) => name !== permission_name));
        }

    }
    function submit(e: React.FormEvent<HTMLFormElement>) {
        e.preventDefault();
        put(route('roles.update', role.id));

    }
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="User Create" />
            <div className='p-3'>
                <div className="flex items-center justify-between mb-4">
                   <form onSubmit={ submit}>
                        <div className="mb-4">
                            <label htmlFor="name" className="block text-sm font-medium text-gray-700">Role Name</label>
                            <input type="text" id="role_name" name="role_name" 
                            value={data.role_name}
                            onChange={(e)=> setData('role_name',e.target.value)}
                            className="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                             />
                            {errors.role_name && <div className="text-red-500 text-sm mt-1">{errors.role_name}</div>}
                        </div>
                        <div className="mb-4">
                             <label htmlFor="permission" className="block text-sm font-medium text-gray-700">Permissions:</label>
                            {
                                permissions.map((xyz, index)=> (
                                    <div key={index}>
                                        <input 
                                            type="checkbox" 
                                            id={`permission-${index}`} 
                                            name="permissions[]" 
                                            value={xyz.id}
                                            checked={data.permissions.includes(xyz.id)} 
                                            onChange={(e)=> handleCheckedData(xyz.id, e.target.checked)}
                                        />
                                        <label htmlFor={`permission-${index}`} className='ml-2'>
                                            {xyz.name}
                                        </label>
                                    </div>
                                ))
                            }
                        </div>
                        <button type="submit" className="btn btn-primary">Update Role</button>
                   </form>
                </div>
            </div>
        </AppLayout>
    );
}
