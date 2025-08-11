import { PlaceholderPattern } from '@/components/ui/placeholder-pattern';
import { useMobileNavigation } from '@/hooks/use-mobile-navigation';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, useForm } from '@inertiajs/react';
import { permission } from 'process';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'User Create',
        href: '/create',
    },
];

export default function Create({ roles}) {
    const {data, setData, post, errors} = useForm({
        name: '',
        email: '',
        password: '',
        // mobile:'',
        // role:'',
        // permission: '',   
    });
    function submit(e: React.FormEvent<HTMLFormElement>) {
        e.preventDefault();
        post(route('users.store'), {
            // onFinish: () => setData('name', ''),
            // preserveScroll: true,
        });

    }

    function handleCheckedData(permission_name, checked) {
        if (checked) {
            setData('permissions', [...data.permissions, permission_name]);
        } else {
            setData('permissions', data.permissions.filter((name) => name !== permission_name));
        }

    }
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="User Create" />
            <div className='p-3'>
                <div className="flex items-center justify-between mb-4">
                   <form onSubmit={ submit}>
                        <div className="mb-4">
                            <label htmlFor="name" className="block text-sm font-medium text-gray-700">Name</label>
                            <input type="text" id="name" name="name" 
                            value={data.name}
                            onChange={(e)=> setData('name',e.target.value)}
                            className="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                             />
                            {errors.name && <div className="text-red-500 text-sm mt-1">{errors.name}</div>}
                        </div>

                        <div className="mb-4">
                            <label htmlFor="email" className="block text-sm font-medium text-gray-700">Email</label>
                            <input type="text" id="email" name="email" 
                            value={data.email}
                            onChange={(e)=> setData('email',e.target.value)}
                            className="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                             />
                            {errors.email && <div className="text-red-500 text-sm mt-1">{errors.email}</div>}
                        </div>

                        <div className="mb-4">
                            <label htmlFor="password" className="block text-sm font-medium text-gray-700">Password</label>
                            <input type="password" id="password" name="password" 
                            value={data.password}
                            onChange={(e)=> setData('password',e.target.value)}
                            className="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                             />
                            {errors.password && <div className="text-red-500 text-sm mt-1">{errors.password}</div>}
                        </div>
                       
                       <div className="mb-4">
                            <label htmlFor="password" className="block text-sm font-medium text-gray-700">Roles</label>
                            {
                                roles.map((role, index) => (
                                    <div key={index}>
                                        <input type="checkbox" id="role" name="role" 
                                            value={role.id}
                                            onChange={(e)=>handleCheckedData(roles.id, roles.checked)} 
                                        /> <span className='ml-2'> {role.name}</span>
                                    </div>
                                ))
                            }
                        </div>
                        <button type="submit" className="btn btn-primary">Create User</button>
                   </form>
                </div>
            </div>
        </AppLayout>
    );
}
