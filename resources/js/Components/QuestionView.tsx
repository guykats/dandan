import type { CompareSide, Operation, Question } from '../types';
import { ItemGroup } from './Items';

export const COMPARE_SYMBOLS = ['<', '=', '>'];

const OP_SYMBOLS: Record<Operation, string> = { '+': '+', '-': '−', '×': '×', ':': ':' };

/** 4372 → "4,372" (Israeli schools write thousands with a comma). */
export function formatNumber(n: number): string {
    return Math.abs(n) >= 1000 ? n.toLocaleString('en-US') : String(n);
}

/** Text for an answer button. */
export function choiceLabel(question: Question, value: number): string {
    if (question.type === 'compare') return COMPARE_SYMBOLS[value];
    if (question.labels) return question.labels[value] ?? '';
    return formatNumber(value);
}

const PICTURE = /\p{Extended_Pictographic}/u;

export function isPicture(text: string): boolean {
    return PICTURE.test(text) && !/[a-zA-Z֐-׿]/.test(text);
}

function Blank({ solved, value }: { solved: boolean; value: string }) {
    return (
        <span className={`inline-flex min-w-[1.2em] justify-center rounded-2xl px-2 ${solved ? 'text-emerald-500' : 'bg-amber-100 text-amber-500'}`}>
            {solved ? value : '?'}
        </span>
    );
}

function Fraction({ top, bottom, solved, answer }: { top: string; bottom: string; solved: boolean; answer: string }) {
    const part = (v: string) => (v === '?' ? <Blank solved={solved} value={answer} /> : <span>{v}</span>);
    return (
        <span className="mx-1 inline-flex flex-col items-center align-middle leading-none" dir="ltr">
            <span className="px-1">{part(top)}</span>
            <span className="my-1 h-1 w-full rounded bg-current" />
            <span className="px-1">{part(bottom)}</span>
        </span>
    );
}

/**
 * Text with fractions written as {3/4} drawn stacked, and ? or ___ drawn as the blank to fill.
 */
export function RichText({ text, solved = false, answer = '' }: { text: string; solved?: boolean; answer?: string }) {
    const parts = text.split(/(\{[^}]+\}|___|\?)/);
    return (
        <>
            {parts.map((part, i) => {
                const fraction = part.match(/^\{([^/]+)\/([^}]+)\}$/);
                if (fraction) return <Fraction key={i} top={fraction[1]} bottom={fraction[2]} solved={solved} answer={answer} />;
                if (part === '?' || part === '___') return <Blank key={i} solved={solved} value={answer} />;
                return <span key={i}>{part}</span>;
            })}
        </>
    );
}

const card = 'animate-pop rounded-3xl bg-white px-4 py-3 font-extrabold tracking-wide shadow-lg sm:rounded-[2rem] sm:px-10 sm:py-5 short:px-6 short:py-2';

/** Font size for a line of math by its length, so 4-digit exercises still fit on a phone. */
function lineSize(length: number): string {
    if (length <= 12) return 'text-5xl sm:text-7xl lg:text-8xl short:text-5xl';
    if (length <= 18) return 'text-4xl sm:text-6xl lg:text-7xl short:text-4xl';
    if (length <= 26) return 'text-3xl sm:text-5xl lg:text-6xl short:text-3xl';
    return 'text-2xl sm:text-4xl lg:text-5xl short:text-2xl';
}

function sideText(side: CompareSide): string {
    return side.expr ? side.expr.replace('-', '−') : formatNumber(side.value);
}

function Ear() {
    return (
        <div className="flex h-24 w-24 items-center justify-center rounded-full bg-sky-100 text-6xl sm:h-32 sm:w-32 sm:text-7xl" aria-hidden>
            <span className="animate-pulse">👂</span>
        </div>
    );
}

export default function QuestionView({ question, solved }: { question: Question; solved: boolean }) {
    switch (question.type) {
        case 'equation': {
            const { a, op, b, result, blank } = question.data;
            const part = (key: 'a' | 'b' | 'result', value: number) =>
                key === blank ? <Blank solved={solved} value={formatNumber(value)} /> : <span>{formatNumber(value)}</span>;
            const length = `${formatNumber(a)} ${op} ${formatNumber(b)} = ${formatNumber(result)}`.length;

            return (
                <div dir="ltr" className={`${card} flex items-center gap-2 sm:gap-4 lg:gap-5 short:gap-3 ${lineSize(length)}`}>
                    {part('a', a)}
                    <span>{OP_SYMBOLS[op]}</span>
                    {part('b', b)}
                    <span>=</span>
                    {part('result', result)}
                </div>
            );
        }

        case 'count':
            return (
                <div className={`${card} flex flex-col items-center gap-3 sm:gap-4`}>
                    <ItemGroup count={question.data.n} kind={question.data.item} size="h-10 w-10 sm:h-16 sm:w-16 short:h-8 short:w-8" />
                    <div className="text-3xl sm:text-5xl short:text-3xl">
                        כמה יש? <Blank solved={solved} value={String(question.data.n)} />
                    </div>
                </div>
            );

        case 'compare': {
            const { left, right, objects } = question.data;
            const symbol = <Blank solved={solved} value={COMPARE_SYMBOLS[question.answer]} />;

            if (objects) {
                return (
                    <div dir="ltr" className={`${card} flex items-center gap-2 text-5xl sm:gap-6 sm:text-7xl short:text-4xl`}>
                        <div className="rounded-2xl bg-rose-50 p-1.5 sm:p-3">
                            <ItemGroup count={left.value} kind="apple" size="h-6 w-6 sm:h-12 sm:w-12 short:h-7 short:w-7" />
                        </div>
                        {symbol}
                        <div className="rounded-2xl bg-lime-50 p-1.5 sm:p-3">
                            <ItemGroup count={right.value} kind="apple-green" size="h-6 w-6 sm:h-12 sm:w-12 short:h-7 short:w-7" />
                        </div>
                    </div>
                );
            }

            const length = sideText(left).length + sideText(right).length + 3;

            return (
                <div dir="ltr" className={`${card} flex items-center gap-3 sm:gap-5 lg:gap-6 ${lineSize(length)}`}>
                    <span>
                        <RichText text={sideText(left)} />
                    </span>
                    {symbol}
                    <span>
                        <RichText text={sideText(right)} />
                    </span>
                </div>
            );
        }

        case 'sequence': {
            const big = question.data.items.some((n) => n !== null && n >= 100);
            return (
                <div dir="ltr" className={`${card} flex flex-wrap items-center justify-center gap-1 px-2 sm:gap-2 sm:px-6 lg:gap-3 lg:px-10 ${big ? 'text-xl sm:text-3xl lg:text-4xl' : 'text-2xl sm:text-5xl lg:text-6xl short:text-3xl'}`}>
                    {question.data.items.map((n, i) => (
                        <span key={i} className="flex items-center gap-1 sm:gap-3">
                            {i > 0 && (
                                <svg viewBox="0 0 24 24" className="h-4 w-4 text-sky-300 sm:h-6 sm:w-6 lg:h-8 lg:w-8" fill="none" stroke="currentColor" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" aria-hidden>
                                    <path d="M9 5l7 7-7 7" />
                                </svg>
                            )}
                            {n === null ? (
                                <Blank solved={solved} value={formatNumber(question.answer)} />
                            ) : big ? (
                                <span className="flex h-11 items-center justify-center rounded-full bg-sky-100 px-3 sm:h-16 sm:px-4">{formatNumber(n)}</span>
                            ) : (
                                <span className="flex h-11 w-11 items-center justify-center rounded-full bg-sky-100 sm:h-20 sm:w-20 lg:h-24 lg:w-24 short:h-12 short:w-12">{n}</span>
                            )}
                        </span>
                    ))}
                </div>
            );
        }

        case 'prompt': {
            const { text, big, bigDir, emoji, listen, long } = question.data;
            const answer = choiceLabel(question, question.answer);
            const bigLength = big?.replace(/\{[^}]+\}/g, 'xx').length ?? 0;

            return (
                <div className={`${card} flex max-w-3xl flex-col items-center gap-2 text-center sm:gap-4 short:gap-1`}>
                    {emoji && <div className="text-8xl leading-none sm:text-9xl short:text-7xl">{emoji}</div>}
                    {listen && <Ear />}
                    {big && (
                        <div dir={bigDir ?? 'ltr'} className={`flex flex-wrap items-center justify-center gap-x-2 ${lineSize(bigLength)}`}>
                            <RichText text={big} solved={solved} answer={answer} />
                        </div>
                    )}
                    {text &&
                        (long ? (
                            <p className="max-w-2xl text-right text-2xl leading-relaxed font-bold sm:text-3xl sm:leading-relaxed">{text}</p>
                        ) : (
                            <p className="text-xl font-bold text-sky-700 sm:text-3xl short:text-lg">{text}</p>
                        ))}
                </div>
            );
        }
    }
}
