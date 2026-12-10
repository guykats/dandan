export type Operation = '+' | '-' | '×' | ':';

export type SubjectId = 'math' | 'english';

export interface Subject {
    id: SubjectId;
    name: string;
}

export interface Kid {
    id: number;
    name: string;
    grade: number;
    avatar: string;
    stars: number;
    stickers: number;
}

export interface SharedProps {
    kid: Kid | null;
    grades: Record<string, string>;
    starsPerSticker: number;
    serverVoice: string | null;
    errors: Record<string, string>;
    [key: string]: unknown;
}

export interface World {
    id: 'sea' | 'savanna' | 'jungle' | 'mountains' | 'sky';
    name: string;
}

export interface StationInfo {
    id: number;
    title: string;
    world: number;
    boss: boolean;
    visual: boolean;
}

export interface JourneyStation {
    id: number;
    world: number;
    title: string;
    boss: boolean;
    bestStars: number;
    unlocked: boolean;
}

export type CountItem = 'apple' | 'star' | 'fish' | 'balloon';

export type Hint =
    | { kind: 'none' }
    | { kind: 'apples'; a: number; b: number; op: Operation }
    | { kind: 'tenframe'; filled: number; total: number }
    | { kind: 'compareObjects'; left: number; right: number }
    | { kind: 'step'; step: number }
    | { kind: 'groups'; rows: number; cols: number }
    | { kind: 'text'; text: string };

interface QuestionBase {
    skill: string;
    label: string;
    speech: string;
    /** English words read after the Hebrew sentence. */
    speechEn?: string | null;
    answer: number;
    choices: number[];
    /** Button texts by choice value (English questions). */
    labels?: string[];
    hint: Hint;
}

export interface EquationQuestion extends QuestionBase {
    type: 'equation';
    data: { a: number; op: Operation; b: number; result: number; blank: 'a' | 'b' | 'result' };
}

export interface CountQuestion extends QuestionBase {
    type: 'count';
    data: { n: number; item: CountItem };
}

export interface CompareSide {
    value: number;
    expr: string | null;
}

export interface CompareQuestion extends QuestionBase {
    type: 'compare';
    data: { left: CompareSide; right: CompareSide; objects: boolean };
}

export interface SequenceQuestion extends QuestionBase {
    type: 'sequence';
    data: { items: (number | null)[] };
}

export interface PromptQuestion extends QuestionBase {
    type: 'prompt';
    data: {
        /** Hebrew instruction line. */
        text?: string;
        /** Big text; may hold fractions as {3/4} and a blank as ? or ___. */
        big?: string;
        bigDir?: 'ltr' | 'rtl';
        emoji?: string;
        /** Show an ear: the question is in what you hear. */
        listen?: boolean;
        /** Long Hebrew text (word problems). */
        long?: boolean;
    };
}

export type Question = EquationQuestion | CountQuestion | CompareQuestion | SequenceQuestion | PromptQuestion;

export interface RoundSummary {
    correct: number;
    stars: number;
    rating: number;
    best_rating: number;
    passed: boolean;
    first_pass: boolean;
    next_station: number | null;
    world_completed: number | null;
    journey_completed: boolean;
    total_stars: number;
    stickers_before: number;
    stickers_after: number;
}
