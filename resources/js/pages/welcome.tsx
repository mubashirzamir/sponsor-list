import { useForm } from '@inertiajs/react';
import React from 'react';

type PaginatedResponse<T> = {
    current_page: number;
    data: T[];
    first_page_url: string;
    from: number;
    last_page: number;
    last_page_url: string;
    links: {
        url: string | null;
        label: string;
        active: boolean;
    }[];
    next_page_url: string | null;
    path: string;
    per_page: number;
    prev_page_url: string;
    to: number;
    total: number;
};

type Sponsor = {
    organization: string;
    town_or_city: string;
    type_or_rating: string;
    route: string;
};

export default function Welcome({ paginatedSponsors }: { paginatedSponsors: PaginatedResponse<Sponsor> }) {
    const queryParams = new URLSearchParams(window.location.search);

    const { data, setData, get } = useForm({
        organization: queryParams.get('organization') || '',
        town_or_city: queryParams.get('town_or_city') || '',
        type_or_rating: queryParams.get('type_or_rating') || '',
        route: queryParams.get('route') || '',
    });

    const handleChange = (e: React.ChangeEvent<HTMLInputElement>) => {
        // eslint-disable-next-line @typescript-eslint/ban-ts-comment
        // @ts-expect-error
        setData(e.target.name, e.target.value);
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        get('/', {
            preserveState: true,
            preserveScroll: true,
        });
    };

    return (
        <div className="p-8">
            <h1 className="mb-4 text-2xl font-bold">Sponsor List</h1>

            <hr className="my-4" />

            <form onSubmit={handleSubmit} className="mb-4">
                <div className="flex max-w-md flex-col gap-4">
                    <label className="flex items-center gap-2">
                        <span className="w-32">Organization</span>
                        <input
                            className="flex-grow rounded border px-2 py-1"
                            type="text"
                            name="organization"
                            placeholder="Organization"
                            value={data.organization}
                            onChange={handleChange}
                        />
                    </label>

                    <label className="flex items-center gap-2">
                        <span className="w-32">Town or City</span>
                        <input
                            className="flex-grow rounded border px-2 py-1"
                            type="text"
                            name="town_or_city"
                            placeholder="Town or City"
                            value={data.town_or_city}
                            onChange={handleChange}
                        />
                    </label>

                    <label className="flex items-center gap-2">
                        <span className="w-32">Type or Rating</span>
                        <input
                            className="flex-grow rounded border px-2 py-1"
                            type="text"
                            name="type_or_rating"
                            placeholder="Type or Rating"
                            value={data.type_or_rating}
                            onChange={handleChange}
                        />
                    </label>

                    <label className="flex items-center gap-2">
                        <span className="w-32">Route</span>
                        <input
                            className="flex-grow rounded border px-2 py-1"
                            type="text"
                            name="route"
                            placeholder="Route"
                            value={data.route}
                            onChange={handleChange}
                        />
                    </label>

                    <button type="submit" className="w-full max-w-xs rounded bg-secondary px-4 py-2 hover:bg-secondary/80">
                        Submit
                    </button>
                </div>
            </form>

            <table className="w-full border-collapse border">
                <thead>
                    <tr className="bg-muted text-left">
                        <th className="border px-2 py-1">Organization</th>
                        <th className="border px-2 py-1">Town or City</th>
                        <th className="border px-2 py-1">Type or Rating</th>
                        <th className="border px-2 py-1">Route</th>
                    </tr>
                </thead>
                <tbody>
                    {paginatedSponsors.data.length === 0 ? (
                        <tr>
                            <td colSpan={4} className="px-2 py-2 text-center text-muted-foreground">
                                No sponsors found.
                            </td>
                        </tr>
                    ) : (
                        paginatedSponsors.data.map((sponsor, idx) => (
                            <tr key={idx}>
                                <td className="border px-2 py-1">{sponsor.organization}</td>
                                <td className="border px-2 py-1">{sponsor.town_or_city}</td>
                                <td className="border px-2 py-1">{sponsor.type_or_rating}</td>
                                <td className="border px-2 py-1">{sponsor.route}</td>
                            </tr>
                        ))
                    )}
                </tbody>
            </table>

            <div className="mt-4 flex flex-wrap gap-2">
                {paginatedSponsors.links.map((link, i) => (
                    <button
                        key={i}
                        disabled={!link.url}
                        onClick={() => get(link.url || '')}
                        className={`rounded border px-3 py-1 text-sm ${
                            link.active ? 'bg-primary font-bold text-white' : 'hover:bg-muted'
                        } ${!link.url ? 'cursor-not-allowed opacity-50' : ''}`}
                        dangerouslySetInnerHTML={{ __html: link.label }}
                    />
                ))}
            </div>
        </div>
    );
}
