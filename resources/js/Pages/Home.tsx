import { Head, Link, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import Eagle, { type EagleMood } from '../Components/Eagle';
import SpeechBubble from '../Components/SpeechBubble';
import { STICKERS } from '../Components/StickerArt';
import TopBar from '../Components/TopBar';
import { speak } from '../lib/speech';
import { useCompact } from '../lib/useMedia';
import type { SharedProps, SubjectId } from '../types';

interface SubjectCard {
    id: SubjectId;
    name: string;
    current: { id: number; title: string };
    passed: number;
    total: number;
}

const LOOK: Record<SubjectId, { icon: string; bg: string; button: string; title: string }> = {
    math: { icon: '🔢', bg: 'from-amber-300 to-orange-400', button: 'bg-white text-orange-600', title: 'חשבון' },
    english: { icon: '🔤', bg: 'from-sky-400 to-indigo-500', button: 'bg-white text-indigo-600', title: 'English' },
};

export default function Home({ subjects }: { subjects: SubjectCard[] }) {
    const { kid, grades, starsPerSticker } = usePage<SharedProps>().props;
    const [mood, setMood] = useState<EagleMood>('idle');
    const compact = useCompact();

    const stars = kid?.stars ?? 0;
    const stickers = kid?.stickers ?? 0;
    const allCollected = stickers >= STICKERS.length;
    const towardNext = stars % starsPerSticker;
    const greeting = `היי ${kid?.name ?? ''}! מה נלמד היום? חשבון או אנגלית?`;

    const greet = () => {
        setMood('cheer');
        void speak(greeting);
        window.setTimeout(() => setMood('idle'), 1600);
    };

    return (
        <div className="flex min-h-dvh flex-col">
            <Head title="בית" />
            <TopBar />

            <main className="flex flex-1 flex-col items-center justify-center gap-5 px-4 pb-8 sm:gap-8 sm:px-6 sm:pb-12 short:gap-3 short:pb-4">
                <div className="flex flex-col items-center gap-3 sm:flex-row sm:gap-8">
                    <button type="button" onClick={greet} className="rounded-full focus-visible:outline-4 focus-visible:outline-sky-500" aria-label="דנדן מדבר">
                        <Eagle mood={mood} size={compact ? 120 : 200} />
                    </button>
                    <SpeechBubble>
                        היי <b>{kid?.name}</b>! {kid?.avatar}
                        <br />
                        מה נלמד היום?
                    </SpeechBubble>
                </div>

                <nav className="flex flex-wrap items-center justify-center gap-2 rounded-3xl bg-white/70 px-3 py-2 shadow sm:gap-3 sm:px-5" aria-label="בחירת כיתה">
                    <span className="text-lg font-bold text-sky-800 sm:text-xl">כיתה:</span>
                    {Object.entries(grades).map(([value, label]) => {
                        const active = Number(value) === kid?.grade;
                        return (
                            <button
                                key={value}
                                type="button"
                                aria-pressed={active}
                                title={label}
                                onClick={() => {
                                    if (active) return;
                                    void speak(label);
                                    router.post('/grade', { grade: Number(value) }, { preserveScroll: true });
                                }}
                                className={`toy-btn flex h-12 w-12 items-center justify-center text-2xl font-extrabold sm:h-14 sm:w-14 sm:text-3xl ${
                                    active ? 'bg-amber-400 text-sky-950 ring-4 ring-amber-200' : 'bg-white text-sky-800'
                                }`}
                            >
                                {label.replace('כיתה ', '')}
                            </button>
                        );
                    })}
                </nav>

                <div className="grid w-full max-w-4xl gap-4 sm:grid-cols-2 sm:gap-6">
                    {subjects.map((subject) => {
                        const look = LOOK[subject.id];
                        const done = subject.passed >= subject.total;
                        return (
                            <section key={subject.id} className={`animate-pop flex flex-col items-center gap-3 rounded-[2rem] bg-gradient-to-br ${look.bg} p-5 text-white shadow-xl sm:gap-4 sm:p-7`}>
                                <Link
                                    href={`/journey/${subject.id}`}
                                    onClick={() => speak(subject.name)}
                                    className="flex items-center gap-3 text-4xl font-extrabold drop-shadow sm:text-5xl"
                                >
                                    <span>{look.icon}</span>
                                    <span dir="auto">{look.title}</span>
                                </Link>
                                <div className="h-3 w-full max-w-xs overflow-hidden rounded-full bg-black/15" title={`${subject.passed} מתוך ${subject.total} תחנות`}>
                                    <span className="block h-full rounded-full bg-white" style={{ width: `${(subject.passed / subject.total) * 100}%` }} />
                                </div>
                                <p className="text-base font-semibold sm:text-lg">
                                    {subject.passed} מתוך {subject.total} תחנות
                                </p>
                                <div className="flex w-full flex-col gap-2 sm:gap-3">
                                    <Link
                                        href={`/play/${subject.id}/${subject.current.id}`}
                                        onClick={() => speak(subject.current.title)}
                                        className={`toy-btn px-4 py-3 text-center text-xl font-extrabold sm:text-2xl ${look.button}`}
                                    >
                                        {done ? '🏆 ' : '▶ '}
                                        {subject.current.title}
                                    </Link>
                                    <Link href={`/journey/${subject.id}`} className="toy-btn bg-white/25 px-4 py-2 text-center text-lg font-bold text-white sm:text-xl">
                                        🗺️ למפה
                                    </Link>
                                </div>
                            </section>
                        );
                    })}
                </div>

                <Link href="/stickers" className="toy-btn flex flex-wrap items-center justify-center gap-2 bg-white px-5 py-3 text-xl font-bold text-sky-800 sm:gap-4 sm:px-8 sm:py-4 sm:text-2xl">
                    <span>📒 האוסף שלי</span>
                    <span className="flex items-center gap-2 text-lg font-semibold text-sky-700">
                        {stickers} מתוך {STICKERS.length}
                    </span>
                    {!allCollected && (
                        <span className="h-3 w-20 overflow-hidden rounded-full bg-sky-100 sm:w-32" title={`עוד ${starsPerSticker - towardNext} כוכבים למדבקה הבאה`}>
                            <span className="block h-full rounded-full bg-amber-400" style={{ width: `${(towardNext / starsPerSticker) * 100}%` }} />
                        </span>
                    )}
                </Link>
            </main>
        </div>
    );
}
