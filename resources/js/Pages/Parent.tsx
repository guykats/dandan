import { Head, Link, router, usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import { englishVoice, getServerVoice, hebrewVoice, isSpeechSupported, onVoicesReady, speak } from '../lib/speech';
import type { SharedProps, SubjectId, World } from '../types';
import VoiceLab, { type VoiceLabProps } from '../Components/VoiceLab';

interface OperationStats {
    total: number;
    correct: number;
}

interface RecentRound {
    id: number;
    station: number;
    stationTitle: string;
    size: number;
    correct: number;
    finishedAt: string;
}

interface KidRow {
    id: number;
    name: string;
    grade: number;
    avatar: string;
    stars: number;
}

interface Report {
    kid: { id: number; name: string; grade: number; gradeLabel: string; stars: number; stickers: number };
    subject: SubjectId;
    grade: number;
    playedGrades: number[];
    journey: {
        current: number;
        currentTitle: string;
        passed: number;
        stationStars: number;
        total: number;
        stations: { id: number; title: string; world: number }[];
    };
    worlds: World[];
    skills: Record<string, string>;
    stats: {
        rounds: number;
        bySkill: Partial<Record<string, OperationStats>>;
        toughest: { label: string; seen: number; mistakes: number }[];
        recentRounds: RecentRound[];
    };
}

interface Props {
    kids: KidRow[];
    avatars: string[];
    subjects: Record<SubjectId, string>;
    selected: Report | null;
    unlockMinutes: number;
    voiceLab: VoiceLabProps | null;
}

function percent(s?: OperationStats): string {
    if (!s || s.total === 0) return '—';
    return `${Math.round((s.correct / s.total) * 100)}%`;
}

function Tile({ label, value, sub }: { label: string; value: string | number; sub?: string }) {
    return (
        <div className="rounded-2xl bg-white p-5 shadow-sm">
            <div className="text-sm font-medium text-slate-500">{label}</div>
            <div className="mt-1 text-3xl font-bold text-slate-900 sm:text-4xl">{value}</div>
            {sub && <div className="mt-1 text-sm text-slate-500">{sub}</div>}
        </div>
    );
}

const dateFormat = new Intl.DateTimeFormat('he-IL', { day: 'numeric', month: 'numeric', hour: '2-digit', minute: '2-digit' });

function RecentRoundsChart({ rounds }: { rounds: RecentRound[] }) {
    const [hover, setHover] = useState<number | null>(null);

    if (rounds.length === 0) {
        return <p className="py-8 text-center text-slate-500">עוד לא שוחקו סבבים.</p>;
    }

    const height = 160;

    return (
        <div className="relative">
            <div className="flex items-end gap-1.5 border-b border-slate-300" style={{ height }} dir="ltr">
                {rounds.map((r, i) => (
                    <div
                        key={r.id}
                        className="relative flex h-full w-full max-w-12 flex-1 items-end"
                        onMouseEnter={() => setHover(i)}
                        onMouseLeave={() => setHover(null)}
                        onClick={() => setHover(hover === i ? null : i)}
                    >
                        <div
                            className={`w-full rounded-t ${hover === i ? 'bg-sky-700' : 'bg-sky-500'}`}
                            style={{ height: `${Math.max(2, (r.correct / r.size) * 100)}%` }}
                        />
                        {hover === i && (
                            <div className="absolute bottom-full left-1/2 z-10 mb-2 -translate-x-1/2 whitespace-nowrap rounded-lg bg-slate-900 px-3 py-2 text-xs text-white shadow" dir="rtl">
                                <div className="font-semibold">{r.correct} מתוך {r.size} בניסיון ראשון</div>
                                <div className="text-slate-300">{dateFormat.format(new Date(r.finishedAt))} · תחנה {r.station}: {r.stationTitle}</div>
                            </div>
                        )}
                    </div>
                ))}
            </div>
            <div className="mt-1 flex justify-between text-xs text-slate-500" dir="ltr">
                <span>ישן</span>
                <span>חדש</span>
            </div>
        </div>
    );
}

function VoiceCheck() {
    const [voiceName, setVoiceName] = useState<string | null | undefined>(undefined);

    useEffect(() => {
        const update = () => setVoiceName(hebrewVoice()?.name ?? null);
        update();
        return onVoicesReady(update);
    }, []);

    const server = getServerVoice();

    if (server) {
        return (
            <div className="flex flex-wrap items-center gap-4">
                <p className="text-emerald-700">✓ הקראה מהשרת ({server.includes('Neural') ? 'Azure' : 'Google'}), קול: {server.replace('he-IL-', '').replace('Neural', '').replace('Chirp3-HD-', '')}</p>
                <button type="button" onClick={() => speak('כמה זה שלוש ועוד ארבע?', { force: true })} className="rounded-xl bg-sky-600 px-4 py-2 font-semibold text-white hover:bg-sky-700">
                    בדיקת קול
                </button>
            </div>
        );
    }

    if (!isSpeechSupported()) {
        return <p className="text-rose-700">הדפדפן הזה לא תומך בהקראה.</p>;
    }

    return (
        <div className="flex flex-wrap items-center gap-4">
            {voiceName ? (
                <p className="text-emerald-700">✓ נמצא קול עברי: {voiceName}</p>
            ) : (
                <p className="text-amber-700">
                    ⚠ לא נמצא קול עברי במחשב הזה. ב-Windows: הגדרות ← זמן ושפה ← שפה ← הוספת עברית, כולל "המרת טקסט לדיבור".
                </p>
            )}
            <button type="button" onClick={() => speak('כמה זה שלוש ועוד ארבע?', { force: true })} className="rounded-xl bg-sky-600 px-4 py-2 font-semibold text-white hover:bg-sky-700">
                בדיקת קול
            </button>
        </div>
    );
}


function EnglishVoiceCheck() {
    const [found, setFound] = useState<boolean | undefined>(undefined);

    useEffect(() => {
        const update = () => setFound(englishVoice() !== null);
        update();
        return onVoicesReady(update);
    }, []);

    return (
        <div className="mt-3 flex flex-wrap items-center gap-4">
            {getServerVoice() ? (
                <p className="text-emerald-700">✓ מילים באנגלית מוקראות מהשרת בקול אמריקאי</p>
            ) : found === false ? (
                <p className="text-amber-700">⚠ לא נמצא קול באנגלית בדפדפן הזה</p>
            ) : (
                <p className="text-emerald-700">✓ מילים באנגלית מוקראות בקול של הדפדפן</p>
            )}
            <button type="button" onClick={() => speak('Hello! Cat, dog, apple.', { force: true, lang: 'en' })} className="rounded-xl bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">
                בדיקת קול באנגלית
            </button>
        </div>
    );
}

function KidForm({
    avatars,
    initial,
    submitLabel,
    onSubmit,
    onCancel,
}: {
    avatars: string[];
    initial: { name: string; grade: number; avatar: string };
    submitLabel: string;
    onSubmit: (values: { name: string; grade: number; avatar: string }) => void;
    onCancel?: () => void;
}) {
    const { grades, errors } = usePage<SharedProps>().props;
    const [name, setName] = useState(initial.name);
    const [grade, setGrade] = useState(initial.grade);
    const [avatar, setAvatar] = useState(initial.avatar);

    return (
        <form
            className="flex flex-col gap-3"
            onSubmit={(e) => {
                e.preventDefault();
                onSubmit({ name: name.trim(), grade, avatar });
            }}
        >
            <div className="flex flex-wrap items-end gap-3">
                <label className="flex flex-col gap-1 text-sm font-medium text-slate-600">
                    שם
                    <input value={name} onChange={(e) => setName(e.target.value)} maxLength={40} className="w-48 rounded-xl border border-slate-300 px-3 py-2 text-lg text-slate-900" placeholder="למשל: דנדן" />
                </label>
                <label className="flex flex-col gap-1 text-sm font-medium text-slate-600">
                    כיתה
                    <select value={grade} onChange={(e) => setGrade(Number(e.target.value))} className="rounded-xl border border-slate-300 bg-white px-3 py-2 text-lg text-slate-900">
                        {Object.entries(grades).map(([value, label]) => (
                            <option key={value} value={value}>
                                {label}
                            </option>
                        ))}
                    </select>
                </label>
            </div>
            <div className="flex flex-wrap gap-1.5" role="radiogroup" aria-label="דמות">
                {avatars.map((a) => (
                    <button
                        key={a}
                        type="button"
                        onClick={() => setAvatar(a)}
                        className={`flex h-11 w-11 items-center justify-center rounded-xl text-2xl ${a === avatar ? 'bg-sky-100 ring-2 ring-sky-500' : 'bg-slate-50 hover:bg-slate-100'}`}
                        aria-pressed={a === avatar}
                    >
                        {a}
                    </button>
                ))}
            </div>
            {(errors.name || errors.grade) && <p className="text-rose-700">{errors.name ?? errors.grade}</p>}
            <div className="flex gap-2">
                <button type="submit" disabled={name.trim() === ''} className="rounded-xl bg-sky-600 px-4 py-2 font-semibold text-white hover:bg-sky-700 disabled:bg-slate-300">
                    {submitLabel}
                </button>
                {onCancel && (
                    <button type="button" onClick={onCancel} className="rounded-xl bg-slate-100 px-4 py-2 font-semibold hover:bg-slate-200">
                        ביטול
                    </button>
                )}
            </div>
        </form>
    );
}

export default function Parent({ kids, avatars, subjects, selected, unlockMinutes, voiceLab }: Props) {
    const [adding, setAdding] = useState(kids.length === 0);
    const [editing, setEditing] = useState(false);
    const [confirmReset, setConfirmReset] = useState(false);
    const [confirmDelete, setConfirmDelete] = useState(false);
    const [unlockTarget, setUnlockTarget] = useState(selected?.journey.current ?? 1);

    useEffect(() => {
        setUnlockTarget(selected?.journey.current ?? 1);
        setEditing(false);
        setConfirmReset(false);
        setConfirmDelete(false);
    }, [selected?.kid.id, selected?.subject, selected?.grade, selected?.journey.current]);

    const { grades } = usePage<SharedProps>().props;
    const show = (kid: number, subject: SubjectId = selected?.subject ?? 'math', grade?: number) =>
        router.get('/parent', grade ? { kid, subject, grade } : { kid, subject }, { preserveScroll: true, preserveState: true });

    const kidUrl = selected ? `/parent/kids/${selected.kid.id}` : '';

    return (
        <div className="min-h-dvh bg-slate-100 text-slate-900 select-text">
            <Head title="אזור הורים" />
            <div className="mx-auto max-w-5xl px-4 py-5 sm:px-6 sm:py-8">
                <header className="mb-4 flex flex-wrap items-center justify-between gap-3 sm:mb-6">
                    <h1 className="text-2xl font-bold sm:text-3xl">אזור הורים</h1>
                    <div className="flex items-center gap-3">
                        <Link href="/kids" className="rounded-xl bg-white px-4 py-2 font-semibold shadow-sm hover:bg-slate-50">חזרה למשחק</Link>
                        <button type="button" onClick={() => router.post('/parent/lock')} className="rounded-xl bg-slate-800 px-4 py-2 font-semibold text-white hover:bg-slate-700">
                            נעילה
                        </button>
                    </div>
                </header>
                <p className="mb-6 text-sm text-slate-500">המסך ננעל אוטומטית אחרי {unlockMinutes} דקות.</p>

                <section className="mb-6 rounded-2xl bg-white p-5 shadow-sm">
                    <h2 className="mb-3 text-lg font-semibold">הילדים</h2>
                    <div className="flex flex-wrap gap-2">
                        {kids.map((k) => (
                            <button
                                key={k.id}
                                type="button"
                                onClick={() => show(k.id)}
                                className={`flex items-center gap-2 rounded-xl px-4 py-2 text-lg font-semibold ${selected?.kid.id === k.id ? 'bg-sky-600 text-white' : 'bg-slate-100 hover:bg-slate-200'}`}
                            >
                                <span className="text-2xl">{k.avatar}</span>
                                {k.name}
                            </button>
                        ))}
                        {!adding && (
                            <button type="button" onClick={() => setAdding(true)} className="rounded-xl border-2 border-dashed border-slate-300 px-4 py-2 text-lg font-semibold text-slate-600 hover:bg-slate-50">
                                ＋ ילד חדש
                            </button>
                        )}
                    </div>

                    {adding && (
                        <div className="mt-4 rounded-xl bg-slate-50 p-4">
                            <h3 className="mb-3 font-semibold">ילד חדש</h3>
                            <KidForm
                                avatars={avatars}
                                initial={{ name: '', grade: 1, avatar: avatars[kids.length % avatars.length] }}
                                submitLabel="הוספה"
                                onSubmit={(values) => router.post('/parent/kids', values, { onSuccess: () => setAdding(false) })}
                                onCancel={kids.length > 0 ? () => setAdding(false) : undefined}
                            />
                        </div>
                    )}

                    {selected && !adding && (
                        <div className="mt-4 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-4">
                            {editing ? (
                                <div className="w-full">
                                    <KidForm
                                        avatars={avatars}
                                        initial={{ name: selected.kid.name, grade: selected.kid.grade, avatar: kids.find((k) => k.id === selected.kid.id)?.avatar ?? avatars[0] }}
                                        submitLabel="שמירה"
                                        onSubmit={(values) => router.put(kidUrl, values, { preserveScroll: true, onSuccess: () => setEditing(false) })}
                                        onCancel={() => setEditing(false)}
                                    />
                                    <p className="mt-2 text-sm text-slate-500">זו הכיתה שהילד פותח בה. הוא יכול לעבור לכל כיתה בעצמו ממסך הבית, וההתקדמות בכל כיתה נשמרת בנפרד.</p>
                                </div>
                            ) : (
                                <>
                                    <span className="text-slate-600">
                                        {selected.kid.name} · {selected.kid.gradeLabel}
                                    </span>
                                    <button type="button" onClick={() => setEditing(true)} className="rounded-xl bg-slate-100 px-3 py-1.5 font-semibold hover:bg-slate-200">
                                        עריכה
                                    </button>
                                    {confirmDelete ? (
                                        <span className="flex flex-wrap items-center gap-2">
                                            <span className="text-rose-700">למחוק את {selected.kid.name} וכל ההתקדמות?</span>
                                            <button type="button" onClick={() => router.delete(kidUrl)} className="rounded-xl bg-rose-600 px-3 py-1.5 font-semibold text-white hover:bg-rose-700">
                                                כן, למחוק
                                            </button>
                                            <button type="button" onClick={() => setConfirmDelete(false)} className="rounded-xl bg-slate-100 px-3 py-1.5 font-semibold hover:bg-slate-200">
                                                ביטול
                                            </button>
                                        </span>
                                    ) : (
                                        <button type="button" onClick={() => setConfirmDelete(true)} className="rounded-xl bg-slate-100 px-3 py-1.5 font-semibold text-rose-700 hover:bg-rose-50">
                                            מחיקה
                                        </button>
                                    )}
                                </>
                            )}
                        </div>
                    )}
                </section>

                {selected && (
                    <>
                        <nav className="mb-4 flex gap-2" aria-label="מקצוע">
                            {(Object.entries(subjects) as [SubjectId, string][]).map(([id, name]) => (
                                <button
                                    key={id}
                                    type="button"
                                    onClick={() => show(selected.kid.id, id, selected.grade)}
                                    className={`rounded-xl px-5 py-2 text-lg font-semibold ${selected.subject === id ? 'bg-slate-800 text-white' : 'bg-white shadow-sm hover:bg-slate-50'}`}
                                >
                                    {name}
                                </button>
                            ))}
                        </nav>
                        <nav className="mb-4 flex flex-wrap items-center gap-2" aria-label="כיתה">
                            <span className="text-sm text-slate-500">כיתה:</span>
                            {Object.entries(grades).map(([value, label]) => {
                                const g = Number(value);
                                const played = selected.playedGrades.includes(g);
                                return (
                                    <button
                                        key={value}
                                        type="button"
                                        onClick={() => show(selected.kid.id, selected.subject, g)}
                                        className={`relative rounded-xl px-3 py-1.5 font-semibold ${selected.grade === g ? 'bg-sky-600 text-white' : 'bg-white shadow-sm hover:bg-slate-50'}`}
                                        title={played ? 'יש התקדמות בכיתה הזאת' : undefined}
                                    >
                                        {label.replace('כיתה ', '')}
                                        {played && <span className="absolute -top-1 -left-1 h-2.5 w-2.5 rounded-full bg-emerald-500" />}
                                    </button>
                                );
                            })}
                            <span className="text-sm text-slate-500">· כרגע משחק ב{selected.kid.gradeLabel}</span>
                        </nav>

                        <section className="mb-4 grid grid-cols-2 gap-4 md:grid-cols-4">
                            <Tile label="תחנה נוכחית" value={selected.journey.current} sub={selected.journey.currentTitle} />
                            <Tile label="תחנות שעברו" value={`${selected.journey.passed} מתוך ${selected.journey.total}`} sub={`${selected.journey.stationStars} כוכבי תחנות מתוך ${selected.journey.total * 3}`} />
                            <Tile label="סבבים שהושלמו" value={selected.stats.rounds} sub={grades[String(selected.grade)]} />
                            <Tile label="כוכבים ומדבקות" value={selected.kid.stars} sub={`${selected.kid.stickers} מדבקות נפתחו (בכל המקצועות)`} />
                        </section>

                        <section className="mb-6 rounded-2xl bg-white p-5 shadow-sm">
                            <h2 className="mb-3 text-lg font-semibold">הצלחה בניסיון ראשון לפי נושא</h2>
                            <div className="grid grid-cols-3 gap-3 md:grid-cols-6">
                                {Object.entries(selected.skills).map(([key, label]) => {
                                    const st = selected.stats.bySkill[key];
                                    return (
                                        <div key={key} className="rounded-xl bg-slate-50 p-3">
                                            <div className="text-sm text-slate-500">{label}</div>
                                            <div className="text-2xl font-bold">{percent(st)}</div>
                                            <div className="text-xs text-slate-500">{st ? `${st.correct} מתוך ${st.total}` : 'עוד לא תורגל'}</div>
                                        </div>
                                    );
                                })}
                            </div>
                        </section>

                        <section className="mb-6 rounded-2xl bg-white p-5 shadow-sm">
                            <h2 className="mb-1 text-lg font-semibold">תשובות נכונות בניסיון ראשון — 15 הסבבים האחרונים</h2>
                            <p className="mb-4 text-sm text-slate-500">מעבר עם העכבר או נגיעה בעמודה מציגים פרטים.</p>
                            <RecentRoundsChart rounds={selected.stats.recentRounds} />
                        </section>

                        <div className="mb-6 grid gap-6 md:grid-cols-2">
                            <section className="rounded-2xl bg-white p-5 shadow-sm">
                                <h2 className="mb-3 text-lg font-semibold">תרגילים שחוזרים כטעות</h2>
                                {selected.stats.toughest.length === 0 ? (
                                    <p className="text-slate-500">אין עדיין טעויות חוזרות.</p>
                                ) : (
                                    <table className="w-full text-right">
                                        <thead className="text-sm text-slate-500">
                                            <tr>
                                                <th className="pb-2 font-medium">תרגיל</th>
                                                <th className="pb-2 font-medium">הופיע</th>
                                                <th className="pb-2 font-medium">טעויות</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {selected.stats.toughest.map((t) => (
                                                <tr key={t.label} className="border-t border-slate-100">
                                                    <td className="py-2 text-lg font-semibold" dir="auto" style={{ textAlign: 'right' }}>{t.label}</td>
                                                    <td className="py-2">{t.seen}</td>
                                                    <td className="py-2">{t.mistakes}</td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                )}
                            </section>

                            <section className="flex flex-col gap-5 rounded-2xl bg-white p-5 shadow-sm">
                                <div>
                                    <h2 className="mb-2 text-lg font-semibold">פתיחת תחנות במסע</h2>
                                    <p className="mb-3 text-sm text-slate-500">
                                        כל תחנה נפתחת אחרי כוכב אחד לפחות בתחנה שלפניה (6 תשובות נכונות מתוך 10). אפשר לפתוח ידנית עד תחנה מסוימת, למשל אם {selected.kid.name} כבר יודע את החומר.
                                    </p>
                                    <div className="flex flex-wrap items-center gap-2">
                                        <select
                                            value={unlockTarget}
                                            onChange={(e) => setUnlockTarget(Number(e.target.value))}
                                            className="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 sm:w-auto"
                                            aria-label="תחנה לפתיחה"
                                        >
                                            {selected.journey.stations.map((st) => (
                                                <option key={st.id} value={st.id}>
                                                    {st.id}. {st.title} ({selected.worlds[st.world].name})
                                                </option>
                                            ))}
                                        </select>
                                        <button
                                            type="button"
                                            onClick={() => router.post(`${kidUrl}/unlock-to`, { subject: selected.subject, grade: selected.grade, station: unlockTarget }, { preserveScroll: true })}
                                            disabled={unlockTarget <= selected.journey.current}
                                            className="rounded-xl bg-sky-600 px-4 py-2 font-semibold text-white hover:bg-sky-700 disabled:bg-slate-300"
                                        >
                                            לפתוח עד התחנה הזאת
                                        </button>
                                    </div>
                                </div>

                                <div>
                                    <h2 className="mb-2 text-lg font-semibold">איפוס</h2>
                                    {confirmReset ? (
                                        <div className="flex flex-wrap items-center gap-3">
                                            <span className="text-rose-700">כל הכוכבים, המדבקות וההיסטוריה של {selected.kid.name} יימחקו. בטוחים?</span>
                                            <button
                                                type="button"
                                                onClick={() => router.post(`${kidUrl}/reset`, {}, { preserveScroll: true, onFinish: () => setConfirmReset(false) })}
                                                className="rounded-xl bg-rose-600 px-4 py-2 font-semibold text-white hover:bg-rose-700"
                                            >
                                                כן, לאפס
                                            </button>
                                            <button type="button" onClick={() => setConfirmReset(false)} className="rounded-xl bg-slate-100 px-4 py-2 font-semibold hover:bg-slate-200">
                                                ביטול
                                            </button>
                                        </div>
                                    ) : (
                                        <button type="button" onClick={() => setConfirmReset(true)} className="rounded-xl bg-slate-100 px-4 py-2 font-semibold text-rose-700 hover:bg-rose-50">
                                            איפוס ההתקדמות של {selected.kid.name}
                                        </button>
                                    )}
                                </div>
                            </section>
                        </div>
                    </>
                )}

                <section className="mb-6 flex flex-col gap-5 rounded-2xl bg-white p-5 shadow-sm">
                    <div>
                        <h2 className="mb-2 text-lg font-semibold">הקראה</h2>
                        <VoiceCheck />
                        <EnglishVoiceCheck />
                    </div>

                    {voiceLab && (
                        <div>
                            <h2 className="mb-2 text-lg font-semibold">מעבדת קול</h2>
                            <VoiceLab {...voiceLab} />
                        </div>
                    )}
                </section>
            </div>
        </div>
    );
}
