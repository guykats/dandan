import { Head, Link, router } from '@inertiajs/react';
import { useEffect } from 'react';
import Eagle from '../Components/Eagle';
import SoundToggle from '../Components/SoundToggle';
import Star from '../Components/Star';
import { speak } from '../lib/speech';

interface KidCard {
    id: number;
    name: string;
    avatar: string;
    grade: number;
    gradeLabel: string;
    stars: number;
}

const COLORS = ['from-amber-300 to-orange-400', 'from-sky-300 to-indigo-400', 'from-emerald-300 to-teal-500', 'from-pink-300 to-rose-400', 'from-violet-300 to-purple-500'];

export default function Kids({ kids }: { kids: KidCard[] }) {
    useEffect(() => {
        void speak(kids.length > 0 ? 'מי משחק היום?' : 'שלום! בקשו מאבא או מאמא להוסיף ילד.', { queue: true });
    }, [kids.length]);

    const choose = (kid: KidCard) => {
        void speak(`היי ${kid.name}!`);
        router.post(`/kids/${kid.id}/select`);
    };

    return (
        <div className="flex min-h-dvh flex-col">
            <Head title="מי משחק?" />
            <header className="flex justify-end px-3 pt-3 sm:px-6 sm:pt-5">
                <SoundToggle />
            </header>

            <main className="flex flex-1 flex-col items-center justify-center gap-6 px-4 pb-10 sm:gap-10">
                <div className="flex items-center gap-3 sm:gap-6">
                    <Eagle size={110} mood="cheer" />
                    <h1 className="text-4xl font-extrabold sm:text-6xl">מי משחק היום?</h1>
                </div>

                <div className="flex flex-wrap items-stretch justify-center gap-4 sm:gap-8">
                    {kids.map((kid, i) => (
                        <button
                            key={kid.id}
                            type="button"
                            onClick={() => choose(kid)}
                            className={`toy-btn animate-pop flex w-40 flex-col items-center gap-2 bg-gradient-to-br ${COLORS[i % COLORS.length]} px-4 py-5 text-white sm:w-56 sm:gap-3 sm:py-8`}
                            style={{ animationDelay: `${i * 120}ms` }}
                        >
                            <span className="flex h-24 w-24 items-center justify-center rounded-full bg-white/90 text-6xl shadow-inner sm:h-32 sm:w-32 sm:text-7xl">{kid.avatar}</span>
                            <span className="max-w-full truncate text-3xl font-extrabold drop-shadow sm:text-4xl">{kid.name}</span>
                            <span className="rounded-full bg-white/30 px-3 py-0.5 text-base font-bold sm:text-lg">{kid.gradeLabel}</span>
                            <span className="flex items-center gap-1 text-lg font-bold">
                                <Star size={22} /> {kid.stars}
                            </span>
                        </button>
                    ))}

                    <Link
                        href="/parent"
                        className="toy-btn flex w-40 flex-col items-center justify-center gap-2 border-4 border-dashed border-sky-300 bg-white/60 px-4 py-5 text-sky-700 sm:w-56 sm:py-8"
                    >
                        <span className="flex h-24 w-24 items-center justify-center rounded-full bg-white text-6xl sm:h-32 sm:w-32">＋</span>
                        <span className="text-2xl font-bold">הוספת ילד</span>
                        <span className="text-sm text-sky-600">דרך אזור ההורים</span>
                    </Link>
                </div>
            </main>
        </div>
    );
}
