<?php

namespace App\Game\English;

/**
 * English vocabulary with Hebrew meanings and a picture (emoji).
 * Emoji are limited to ones that render on Windows 10 and older phones.
 */
class WordBank
{
    /** @var array<string, list<array{0: string, 1: string, 2: string}>> category => [english, hebrew, emoji] */
    public const WORDS = [
        'farm' => [
            ['cat', 'חתול', '🐱'], ['dog', 'כלב', '🐶'], ['cow', 'פרה', '🐄'], ['horse', 'סוס', '🐴'],
            ['pig', 'חזיר', '🐷'], ['duck', 'ברווז', '🦆'], ['sheep', 'כבשה', '🐑'], ['chicken', 'תרנגולת', '🐔'],
            ['mouse', 'עכבר', '🐭'], ['fish', 'דג', '🐟'], ['bird', 'ציפור', '🐦'], ['rabbit', 'ארנב', '🐰'],
        ],
        'wild' => [
            ['lion', 'אריה', '🦁'], ['tiger', 'נמר', '🐯'], ['elephant', 'פיל', '🐘'], ['monkey', 'קוף', '🐵'],
            ['bear', 'דוב', '🐻'], ['snake', 'נחש', '🐍'], ['giraffe', 'ג׳ירפה', '🦒'], ['zebra', 'זברה', '🦓'],
            ['frog', 'צפרדע', '🐸'], ['turtle', 'צב', '🐢'], ['owl', 'ינשוף', '🦉'], ['fox', 'שועל', '🦊'],
            ['bee', 'דבורה', '🐝'], ['eagle', 'נשר', '🦅'], ['bat', 'עטלף', '🦇'], ['bug', 'חיפושית', '🐞'],
        ],
        'colors' => [
            ['red', 'אדום', '🔴'], ['blue', 'כחול', '🔵'], ['green', 'ירוק', '🟢'], ['yellow', 'צהוב', '🟡'],
            ['orange', 'כתום', '🟠'], ['purple', 'סגול', '🟣'], ['black', 'שחור', '⚫'], ['white', 'לבן', '⚪'],
            ['brown', 'חום', '🟤'],
        ],
        'numbers' => [
            ['one', 'אחת', '1'], ['two', 'שתיים', '2'], ['three', 'שלוש', '3'], ['four', 'ארבע', '4'],
            ['five', 'חמש', '5'], ['six', 'שש', '6'], ['seven', 'שבע', '7'], ['eight', 'שמונה', '8'],
            ['nine', 'תשע', '9'], ['ten', 'עשר', '10'],
        ],
        'teens' => [
            ['eleven', 'אחת עשרה', '11'], ['twelve', 'שתים עשרה', '12'], ['thirteen', 'שלוש עשרה', '13'],
            ['fourteen', 'ארבע עשרה', '14'], ['fifteen', 'חמש עשרה', '15'], ['sixteen', 'שש עשרה', '16'],
            ['seventeen', 'שבע עשרה', '17'], ['eighteen', 'שמונה עשרה', '18'], ['nineteen', 'תשע עשרה', '19'],
            ['twenty', 'עשרים', '20'],
        ],
        'tens' => [
            ['thirty', 'שלושים', '30'], ['forty', 'ארבעים', '40'], ['fifty', 'חמישים', '50'], ['sixty', 'שישים', '60'],
            ['seventy', 'שבעים', '70'], ['eighty', 'שמונים', '80'], ['ninety', 'תשעים', '90'], ['hundred', 'מאה', '100'],
        ],
        'fruit' => [
            ['apple', 'תפוח', '🍎'], ['banana', 'בננה', '🍌'], ['grapes', 'ענבים', '🍇'], ['lemon', 'לימון', '🍋'],
            ['strawberry', 'תות', '🍓'], ['watermelon', 'אבטיח', '🍉'], ['cherry', 'דובדבן', '🍒'], ['pear', 'אגס', '🍐'],
            ['carrot', 'גזר', '🥕'], ['tomato', 'עגבנייה', '🍅'], ['corn', 'תירס', '🌽'],
        ],
        'food' => [
            ['cake', 'עוגה', '🍰'], ['pizza', 'פיצה', '🍕'], ['bread', 'לחם', '🍞'], ['milk', 'חלב', '🥛'],
            ['egg', 'ביצה', '🥚'], ['cheese', 'גבינה', '🧀'], ['cookie', 'עוגייה', '🍪'], ['candy', 'סוכרייה', '🍬'],
            ['juice', 'מיץ', '🧃'], ['water', 'מים', '💧'], ['honey', 'דבש', '🍯'], ['soup', 'מרק', '🍲'],
        ],
        'body' => [
            ['eye', 'עין', '👁️'], ['ear', 'אוזן', '👂'], ['nose', 'אף', '👃'], ['mouth', 'פה', '👄'],
            ['hand', 'יד', '✋'], ['foot', 'כף רגל', '🦶'], ['leg', 'רגל', '🦵'], ['tooth', 'שן', '🦷'],
            ['arm', 'זרוע', '💪'],
        ],
        'things' => [
            ['ball', 'כדור', '⚽'], ['book', 'ספר', '📖'], ['bag', 'תיק', '🎒'], ['pen', 'עט', '🖊️'],
            ['pencil', 'עיפרון', '✏️'], ['bed', 'מיטה', '🛏️'], ['door', 'דלת', '🚪'], ['box', 'קופסה', '📦'],
            ['cup', 'כוס', '☕'], ['hat', 'כובע', '🎩'], ['key', 'מפתח', '🔑'], ['clock', 'שעון', '🕒'],
            ['phone', 'טלפון', '📱'], ['ring', 'טבעת', '💍'], ['sock', 'גרב', '🧦'], ['shoe', 'נעל', '👟'],
            ['shirt', 'חולצה', '👕'], ['drum', 'תוף', '🥁'], ['bell', 'פעמון', '🔔'], ['gift', 'מתנה', '🎁'],
            ['map', 'מפה', '🗺️'], ['cap', 'כובע מצחייה', '🧢'], ['net', 'רשת', '🥅'], ['umbrella', 'מטרייה', '☂️'],
        ],
        'transport' => [
            ['car', 'מכונית', '🚗'], ['bus', 'אוטובוס', '🚌'], ['bike', 'אופניים', '🚲'], ['boat', 'סירה', '⛵'],
            ['train', 'רכבת', '🚆'], ['plane', 'מטוס', '✈️'], ['truck', 'משאית', '🚚'], ['van', 'טנדר', '🚐'],
        ],
        'nature' => [
            ['sun', 'שמש', '☀️'], ['moon', 'ירח', '🌙'], ['star', 'כוכב', '⭐'], ['tree', 'עץ', '🌳'],
            ['flower', 'פרח', '🌸'], ['rain', 'גשם', '🌧️'], ['snow', 'שלג', '❄️'], ['cloud', 'ענן', '☁️'],
            ['rainbow', 'קשת בענן', '🌈'], ['sea', 'ים', '🌊'], ['fire', 'אש', '🔥'], ['leaf', 'עלה', '🍃'],
            ['house', 'בית', '🏠'],
        ],
        'people' => [
            ['mother', 'אמא', '👩'], ['father', 'אבא', '👨'], ['baby', 'תינוק', '👶'], ['boy', 'ילד', '👦'],
            ['girl', 'ילדה', '👧'], ['king', 'מלך', '🤴'], ['queen', 'מלכה', '👸'], ['grandma', 'סבתא', '👵'],
            ['grandpa', 'סבא', '👴'],
        ],
        'school' => [
            ['school', 'בית ספר', '🏫'], ['scissors', 'מספריים', '✂️'], ['ruler', 'סרגל', '📏'],
            ['computer', 'מחשב', '💻'], ['letter', 'מכתב', '✉️'], ['paper', 'דף', '📄'], ['crayon', 'צבע', '🖍️'],
            ['notebook', 'מחברת', '📓'], ['desk', 'שולחן', '🪑'],
        ],
        'verbs' => [
            ['run', 'לרוץ', '🏃'], ['swim', 'לשחות', '🏊'], ['eat', 'לאכול', '🍽️'], ['sleep', 'לישון', '😴'],
            ['sing', 'לשיר', '🎤'], ['dance', 'לרקוד', '💃'], ['write', 'לכתוב', '✍️'], ['play', 'לשחק', '🎮'],
            ['cry', 'לבכות', '😢'], ['laugh', 'לצחוק', '😂'], ['drink', 'לשתות', '🥤'], ['read', 'לקרוא', '📚'],
            ['jump', 'לקפוץ', '🦘'], ['cook', 'לבשל', '🍳'], ['draw', 'לצייר', '🎨'], ['ride', 'לרכוב', '🚴'],
        ],
        'adjectives' => [
            ['big', 'גדול', '🐘'], ['small', 'קטן', '🐜'], ['happy', 'שמח', '😀'], ['sad', 'עצוב', '😞'],
            ['hot', 'חם', '🥵'], ['cold', 'קר', '🥶'], ['fast', 'מהיר', '🚀'], ['slow', 'איטי', '🐌'],
            ['angry', 'כועס', '😠'], ['tired', 'עייף', '🥱'], ['new', 'חדש', '✨'], ['old', 'ישן', '🏚️'],
            ['tall', 'גבוה', '🦒'], ['funny', 'מצחיק', '🤡'],
        ],
        'clothes' => [
            ['dress', 'שמלה', '👗'], ['coat', 'מעיל', '🧥'], ['jeans', 'ג׳ינס', '👖'], ['glasses', 'משקפיים', '👓'],
            ['scarf', 'צעיף', '🧣'], ['gloves', 'כפפות', '🧤'], ['boots', 'מגפיים', '👢'], ['skirt', 'חצאית', '👗'],
            ['shirt', 'חולצה', '👕'], ['shoes', 'נעליים', '👟'],
        ],
        'places' => [
            ['park', 'פארק', '🏞️'], ['hospital', 'בית חולים', '🏥'], ['shop', 'חנות', '🏪'], ['beach', 'חוף', '🏖️'],
            ['library', 'ספרייה', '📚'], ['restaurant', 'מסעדה', '🍽️'], ['city', 'עיר', '🏙️'], ['zoo', 'גן חיות', '🦁'],
            ['airport', 'שדה תעופה', '✈️'], ['bank', 'בנק', '🏦'], ['garden', 'גינה', '🌷'], ['kitchen', 'מטבח', '🍳'],
            ['bathroom', 'חדר אמבטיה', '🛁'], ['bedroom', 'חדר שינה', '🛏️'], ['street', 'רחוב', '🛣️'], ['village', 'כפר', '🏡'],
        ],
        'jobs' => [
            ['doctor', 'רופא', '🩺'], ['nurse', 'אחות', '💉'], ['policeman', 'שוטר', '👮'], ['firefighter', 'כבאי', '🚒'],
            ['farmer', 'חקלאי', '🚜'], ['chef', 'טבח', '🍲'], ['pilot', 'טייס', '✈️'], ['driver', 'נהג', '🚕'],
            ['singer', 'זמר', '🎤'], ['artist', 'צייר', '🎨'], ['student', 'תלמיד', '🎓'], ['dentist', 'רופא שיניים', '🦷'],
            ['teacher', 'מורה', '🏫'], ['soldier', 'חייל', '🪖'],
        ],
        'sports' => [
            ['football', 'כדורגל', '⚽'], ['basketball', 'כדורסל', '🏀'], ['tennis', 'טניס', '🎾'], ['swimming', 'שחייה', '🏊'],
            ['running', 'ריצה', '🏃'], ['game', 'משחק', '🎲'], ['team', 'קבוצה', '👥'], ['winner', 'מנצח', '🏆'],
        ],
        'time' => [
            ['morning', 'בוקר', '🌅'], ['night', 'לילה', '🌙'], ['today', 'היום', '📅'], ['tomorrow', 'מחר', '➡️'],
            ['yesterday', 'אתמול', '⬅️'], ['week', 'שבוע', '🗓️'], ['year', 'שנה', '🎆'], ['hour', 'שעה', '⏰'],
            ['minute', 'דקה', '⏱️'], ['weekend', 'סוף שבוע', '🎉'], ['birthday', 'יום הולדת', '🎂'], ['holiday', 'חופשה', '🏖️'],
        ],
        'verbs2' => [
            ['buy', 'לקנות', ''], ['sell', 'למכור', ''], ['open', 'לפתוח', ''], ['close', 'לסגור', ''],
            ['help', 'לעזור', ''], ['learn', 'ללמוד', ''], ['teach', 'ללמד', ''], ['think', 'לחשוב', ''],
            ['know', 'לדעת', ''], ['want', 'לרצות', ''], ['find', 'למצוא', ''], ['lose', 'לאבד', ''],
            ['win', 'לנצח', ''], ['begin', 'להתחיל', ''], ['finish', 'לסיים', ''], ['travel', 'לטייל', ''],
            ['visit', 'לבקר', ''], ['wait', 'לחכות', ''], ['remember', 'לזכור', ''], ['forget', 'לשכוח', ''],
        ],
        'abstract' => [
            ['always', 'תמיד', ''], ['never', 'אף פעם', ''], ['sometimes', 'לפעמים', ''], ['because', 'כי', ''],
            ['but', 'אבל', ''], ['important', 'חשוב', ''], ['difficult', 'קשה', ''], ['beautiful', 'יפה', ''],
            ['dangerous', 'מסוכן', ''], ['quiet', 'שקט', ''], ['loud', 'רועש', ''], ['strong', 'חזק', ''],
            ['weak', 'חלש', ''], ['rich', 'עשיר', ''], ['brave', 'אמיץ', ''], ['kind', 'נחמד', ''],
            ['clever', 'חכם', ''], ['free', 'חופשי', ''], ['busy', 'עסוק', ''], ['together', 'ביחד', ''],
        ],
    ];

    public const OPPOSITES = [
        ['big', 'small'], ['hot', 'cold'], ['happy', 'sad'], ['fast', 'slow'], ['tall', 'short'],
        ['old', 'new'], ['open', 'closed'], ['day', 'night'], ['up', 'down'], ['good', 'bad'],
        ['yes', 'no'], ['long', 'short'], ['clean', 'dirty'], ['full', 'empty'], ['wet', 'dry'],
        ['in', 'out'], ['boy', 'girl'], ['black', 'white'], ['first', 'last'], ['easy', 'hard'],
    ];

    public const DAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    public const MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

    /**
     * Entries of the given categories.
     *
     * @param  list<string>  $categories
     * @return list<array{en: string, he: string, emoji: string, cat: string}>
     */
    public static function from(array $categories): array
    {
        $out = [];
        foreach ($categories as $cat) {
            foreach (self::WORDS[$cat] ?? [] as [$en, $he, $emoji]) {
                $out[] = ['en' => $en, 'he' => $he, 'emoji' => $emoji, 'cat' => $cat];
            }
        }

        return $out;
    }

    /** @return array<string, true> every English word in the bank, for checks that a distractor isn't a real word */
    public static function allWords(): array
    {
        static $all = null;
        if ($all === null) {
            $all = [];
            foreach (self::WORDS as $entries) {
                foreach ($entries as [$en]) {
                    $all[$en] = true;
                }
            }
            foreach (self::OPPOSITES as [$a, $b]) {
                $all[$a] = true;
                $all[$b] = true;
            }
            foreach (['hot', 'hit', 'hut', 'cut', 'cot', 'bed', 'bad', 'bud', 'bid', 'pin', 'pen', 'pan', 'pun', 'big', 'bag', 'bog', 'beg', 'bug', 'dig', 'dug', 'fin', 'fan', 'fun', 'fox', 'fix', 'fax', 'map', 'mop', 'cap', 'cop', 'cup', 'cub', 'can', 'con', 'ten', 'tin', 'tan', 'ton', 'sun', 'sin', 'son', 'net', 'nut', 'not', 'nit', 'pig', 'peg', 'pug', 'bat', 'bit', 'but', 'bet', 'cat', 'hat', 'mat', 'rat', 'sat', 'pat', 'fat', 'vat', 'dog', 'dot', 'log', 'leg', 'lag', 'lug', 'jog', 'jug', 'jig', 'box', 'bus', 'bun', 'ban', 'ben', 'web', 'wet', 'wit', 'hen', 'hem', 'him', 'ham', 'hum', 'ball', 'bell', 'bill', 'bull', 'doll', 'dull', 'tell', 'tall', 'till', 'toll', 'fill', 'fall', 'fell', 'full', 'sock', 'sack', 'suck', 'sick', 'lock', 'lick', 'luck', 'lack', 'duck', 'deck', 'dock', 'rock', 'rack', 'neck', 'nick', 'pack', 'pick', 'peck', 'puck', 'back', 'bake', 'bike', 'cake', 'coke', 'cone', 'cane', 'line', 'lane', 'lone', 'like', 'lake', 'make', 'mike', 'nose', 'rose', 'rise', 'ride', 'rode', 'side', 'tide', 'time', 'tame', 'tome', 'game', 'gate', 'cute', 'kite', 'note', 'nice', 'mice', 'rice', 'race', 'face', 'fire', 'fine', 'five', 'hive', 'dive', 'dove', 'love', 'live', 'give', 'have', 'save', 'wave', 'cave', 'boat', 'goat', 'coat', 'moat', 'meat', 'seat', 'heat', 'beat', 'feet', 'meet', 'sheep', 'ship', 'shop', 'shape', 'fish', 'dish', 'wish', 'cow', 'how', 'now', 'row', 'low', 'bow', 'tow', 'sow', 'car', 'bar', 'far', 'jar', 'tar', 'war', 'star', 'stir', 'stem', 'step', 'stop', 'tree', 'free', 'three', 'there', 'their', 'here', 'hear', 'bear', 'pear', 'year', 'near', 'ear', 'eye', 'arm', 'art', 'ant', 'and', 'end', 'add', 'odd', 'egg', 'leg', 'red', 'rod', 'rid', 'bed', 'bad', 'sad', 'mad', 'dad', 'had', 'lad', 'pad', 'did', 'kid', 'lid', 'rib', 'rub', 'tub', 'cub', 'pub', 'sub', 'hug', 'mug', 'rug', 'tug', 'cap', 'tap', 'lap', 'nap', 'gap', 'zip', 'tip', 'lip', 'hip', 'dip', 'sip', 'top', 'hop', 'pop', 'cop', 'van', 'man', 'men', 'pan', 'ran', 'run', 'gun', 'bun', 'win', 'won', 'wing', 'king', 'ring', 'sing', 'song', 'long', 'lung', 'hang', 'bang', 'book', 'look', 'cook', 'took', 'hook', 'foot', 'boot', 'root', 'moon', 'soon', 'noon', 'room', 'roof', 'door', 'poor', 'four', 'pour', 'your', 'hour', 'our', 'rain', 'pain', 'main', 'gain', 'train', 'brain', 'drain', 'milk', 'silk', 'cake', 'bread', 'broad', 'dear', 'deer', 'beer'] as $w) {
                $all[$w] = true;
            }
        }

        return $all;
    }
}
