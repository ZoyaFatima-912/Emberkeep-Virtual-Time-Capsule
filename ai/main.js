// main.js
import express from "express";
import dotenv from "dotenv";
import cors from "cors";
import { GoogleGenAI } from "@google/genai";

dotenv.config();

const PORT = process.env.PORT || 9000;
const app = express();

app.use(cors({ origin: true }));
app.use(express.json({ limit: "1mb" }));

const ai = new GoogleGenAI({ apiKey: process.env.GEMINI_API_KEY });
// tester
app.get("/", (req, res) => res.send("Gemini proxy running"));

app.post("/api/chat", async (req, res) => {
  try {
    const { prompt } = req.body;
    if (!prompt || !prompt.trim()) {
      return res.status(400).json({ error: "prompt required" });
    }

    const response = await ai.models.generateContent({
      model: "gemini-2.5-flash",
      contents: prompt,
    });

    let text = response?.text ?? null;
    if (!text && Array.isArray(response?.candidates) && response.candidates.length) {
      text = response.candidates[0]?.content?.parts?.[0]?.text ?? null;
    }

    return res.json({ output: text ?? "No text response" });
  } catch (err) {
    console.error("Gemini error:", err);
    return res.status(500).json({ error: err.message || String(err) });
  }
});

app.listen(PORT, () => {
  console.log(`Gemini proxy listening at http://localhost:${PORT}`);
});
