const { GoogleGenAI } = require('@google/genai');
require('dotenv').config();

const apiKey = process.env.GEMINI_API_KEY;
console.log("Testing API Key:", apiKey ? apiKey.substring(0, 12) + "..." : "Not Found");

async function testConnection() {
    if (!apiKey) {
        console.error("❌ GEMINI_API_KEY is missing in .env");
        return;
    }

    console.log("\n--- Testing Multiple Models ---\n");

    const modelsToTest = [
        "gemini-2.0-flash-lite-001",
        "gemini-2.0-flash-lite",
        "gemini-2.0-flash",
        "gemma-3-1b-it"  // Smaller model, might have better availability
    ];

    const ai = new GoogleGenAI({ apiKey: apiKey });

    for (const modelName of modelsToTest) {
        console.log(`Testing: ${modelName}...`);
        try {
            const result = await ai.models.generateContent({
                model: modelName,
                contents: "Say 'Hello' in one word.",
            });
            console.log(`  ✅ SUCCESS! Response: "${result.text().trim()}"\n`);
            console.log(`\n🎉 WORKING MODEL FOUND: ${modelName}`);
            console.log(`   Update server.js line 307 to use this model.`);
            return; // Stop on first success
        } catch (error) {
            const msg = error.message || "";
            if (msg.includes('429') || msg.includes('Quota') || msg.includes('limit')) {
                console.log(`  ⚠️ Rate Limited\n`);
            } else if (msg.includes('404')) {
                console.log(`  ❌ Model Not Found\n`);
            } else {
                console.log(`  ❌ Error: ${msg.substring(0, 80)}\n`);
            }
        }
    }

    console.log("\n❌ All models failed. Your API key may have exhausted its daily quota.");
    console.log("   Try again tomorrow, or create a new API key in a new Google Cloud Project.");
}

testConnection();
