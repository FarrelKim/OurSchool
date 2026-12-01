import TelegramBot from 'node-telegram-bot-api';

// ==============================
// CONFIG
// ==============================
const TOKEN = '7991851184:AAE8lb3ZF4h3R76d8HyXUrB_kge2JlRkPhM';
const ADMIN_ID = '6597992028';

const bot = new TelegramBot(TOKEN, { polling: true });

// ==============================
// KNOWLEDGE BASE
// ==============================
const knowledgeBase = [

    // About Website
    {
        keywords: ['about', 'website', 'ourschool', 'platform', 'what is'],
        response: `🌐 *About OurSchool*

OurSchool is a digital platform that collects and provides complete data of *all schools in Semarang City*.

📚 *What we provide*:
• School names & levels (SD / SMP / SMA / SMK)
• Public & private schools
• School addresses & locations
• Contact information
• General registration info

🎯 *Our goal*:
To help students, parents, and teachers easily find accurate school information in Semarang.

This website does *not represent a single school* — it is a *school data directory*.`
    },

    // School Levels
    {
        keywords: ['sd', 'elementary'],
        response: `🏫 *Elementary Schools (SD) in Semarang*

We provide data for *public and private SD* in Semarang, including:
• School name
• Address
• District (Kecamatan)
• Contact info

🔎 Use the website search feature to filter schools by district or status.`
    },
    {
        keywords: ['smp', 'junior'],
        response: `🏫 *Junior High Schools (SMP) in Semarang*

Our database includes:
• SMP Negeri
• SMP Swasta
• School locations
• Contact numbers

📍 You can search schools by area or name on the website.`
    },
    {
        keywords: ['sma', 'senior'],
        response: `🏫 *Senior High Schools (SMA) in Semarang*

Available data:
• SMA Negeri
• SMA Swasta
• Address & district
• General school information

📘 Perfect for students preparing for higher education.`
    },
    {
        keywords: ['smk', 'vocational'],
        response: `🏫 *Vocational Schools (SMK) in Semarang*

Our platform covers:
• SMK Negeri & Swasta
• Majors & focus areas
• Locations
• Contact info

🛠 Ideal for students seeking skill-based education.`
    },

    // Search
    {
        keywords: ['search', 'find', 'lookup', 'cari'],
        response: `🔍 *How to Find a School*

You can search schools by:
• School name
• Education level (SD / SMP / SMA / SMK)
• District (Kecamatan)
• Public or private status

👉 Use the search feature on our website for detailed results.`
    },

    // Registration Info (General)
    {
        keywords: ['registration', 'enroll', 'apply', 'ppdb'],
        response: `📝 *School Registration Information*

Registration procedures depend on each school.

📌 *General guidance*:
• Public schools usually follow *PPDB regulations*
• Private schools set their own admission rules
• Check each school profile for details

⚠️ OurSchool does *not handle registration* — we only provide school information.`
    },

    // Contact
    {
        keywords: ['contact', 'admin', 'help', 'support'],
        response: `📞 *Contact & Support*

Need help or found incorrect data?

📧 Email: support@ourschool.id
🌐 Website: www.ourschool.id

You can also ask questions here, and our admin will assist you.`
    }
];

// ==============================
// MATCH RESPONSE
// ==============================
function findMatchingResponse(message) {
    const text = message.toLowerCase();
    for (const item of knowledgeBase) {
        for (const keyword of item.keywords) {
            if (text.includes(keyword)) {
                return item.response;
            }
        }
    }
    return null;
}

// ==============================
// START COMMAND
// ==============================
bot.onText(/\/start/, (msg) => {
    const chatId = msg.chat.id;

    const welcomeMessage = `👋 *Welcome to OurSchool Bot!*

I help you find information about *all schools in Semarang City*.

📌 Choose a topic below or type your question freely.`;

    const keyboard = {
        reply_markup: {
            keyboard: [
                [{ text: '🏫 SD' }, { text: '🏫 SMP' }],
                [{ text: '🏫 SMA' }, { text: '🏫 SMK' }],
                [{ text: '🔍 Search School' }],
                [{ text: '📝 Registration Info' }],
                [{ text: '🌐 About Website' }],
                [{ text: '📞 Contact Admin' }]
            ],
            resize_keyboard: true
        }
    };

    bot.sendMessage(chatId, welcomeMessage, { parse_mode: 'Markdown', ...keyboard });
});

// ==============================
// MESSAGE HANDLER
// ==============================
bot.on('message', (msg) => {
    const chatId = msg.chat.id;
    const text = msg.text;

    if (!text || text.startsWith('/')) return;

    const buttonMap = {
        '🏫 SD': 'sd',
        '🏫 SMP': 'smp',
        '🏫 SMA': 'sma',
        '🏫 SMK': 'smk',
        '🔍 Search School': 'search',
        '📝 Registration Info': 'registration',
        '🌐 About Website': 'about',
        '📞 Contact Admin': 'contact'
    };

    const searchText = buttonMap[text] || text;
    const response = findMatchingResponse(searchText);

    if (response) {
        bot.sendMessage(chatId, response, { parse_mode: 'Markdown' });
    } else {
        bot.sendMessage(chatId,
            `🤔 *Sorry, I don't have that information yet.*

Your question has been forwarded to our admin.
You will receive a reply soon 🙏`,
            { parse_mode: 'Markdown' }
        );

        bot.sendMessage(ADMIN_ID,
            `📩 *New Question*

👤 User: ${msg.from.first_name}
🆔 ID: ${msg.from.id}
💬 Message: ${text}`,
            { parse_mode: 'Markdown' }
        );
    }
});

// ==============================
// AUTO SEND START ON FIRST MESSAGE
// ==============================
bot.on('new_chat_members', (msg) => {
    const chatId = msg.chat.id;
    bot.sendMessage(chatId, `/start`);
});

bot.on('message', (msg) => {
    // Jika user baru memulai chat (tanpa perintah), kirim /start
    if (msg.text === undefined && msg.chat.type === 'private') {
        bot.sendMessage(msg.chat.id, `/start`);
    }
});

// ==============================
// ERROR HANDLING
// ==============================
bot.on('polling_error', (err) => {
    console.log('Polling error:', err);
});

console.log('🤖 OurSchool Bot is running...');

// ==============================
// ADMIN REPLY FEATURE
// ==============================
bot.onText(/\/reply (\d+) (.+)/, (msg, match) => {
    // Only allow admin to reply
    if (msg.from.id.toString() !== ADMIN_ID) {
        bot.sendMessage(msg.chat.id, '❌ Only admin can use this command.');
        return;
    }
    const userId = match[1];
    const replyMsg = match[2];
    bot.sendMessage(userId,
        `📬 *Admin Reply*\n\n${replyMsg}`,
        { parse_mode: 'Markdown' }
    );
    bot.sendMessage(msg.chat.id, '✅ Reply sent to user.');
});
