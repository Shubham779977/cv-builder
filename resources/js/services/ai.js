// ai.js
import OpenAI from "openai";

// OpenAI client initialize
const client = new OpenAI({
  apiKey: import.meta.env.VITE_OPENAI_API_KEY, // .env file me set karo
  dangerouslyAllowBrowser: true                // agar frontend me direct call kar rahe ho
});

export async function generateCoverLetter(skills, experience, jobDescription, personal_details) {
  const safeSkills = (skills || []).filter(Boolean);
  const safeExperience = (experience || []).filter(Boolean);
  const safePersonalDetails = personal_details 
    ? [
        personal_details.name,
        personal_details.address,
        personal_details.email,
        personal_details.phone
      ].filter(Boolean).join("\n")
    : "";

    let candidateInfo = "";
  if (safeSkills.length) {
    candidateInfo += `\nCandidate Skills:\n${safeSkills.join(", ")}\n`;
  }
  if (safeExperience.length) {
    candidateInfo += `\nCandidate Experience:\n${safeExperience.join(", ")}\n`;
  }
  if (safePersonalDetails) {
    candidateInfo += `\nCandidate Personal Details:\n${safePersonalDetails}\n`;
  }

  const prompt = `
Generate a professional cover letter tailored for this job description:
${jobDescription}

Candidate Skills:
${safeSkills.join(", ")}

Candidate Experience:
${safeExperience.join(", ")}

Candidate Personal Details:
${safePersonalDetails}
Requirements:
- Use a professional, confident tone.
- Address the hiring manager as "Dear Hiring Manager" if no name is given.
- Highlight strengths relevant to the job description.
- Keep the letter under 350 words.
- Output only the cover letter text, no explanations.
  `;

  const completion = await client.chat.completions.create({
    model: "gpt-5",
    messages: [{ role: "user", content: prompt }]
  });

  return completion.choices[0].message.content;
}


export async function tailorResume(blocks, jobDescription) {
  const res = await fetch("/api/ai/tailor-resume", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ blocks, jobDescription }),
  });
  return await res.json();
}

// resources/js/services/ai.js
export async function aiSuggest(prompt) {
  const res = await fetch('/api/ai/suggest', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ prompt })
  });
  return await res.json();
}

export async function rewriteBullets(role, bullets) {
  const res = await fetch('/api/ai/rewrite-bullets', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ role, bullets })
  });
  return await res.json();
}

export async function generateSummary(blocks) {
  const res = await fetch('/api/ai/summary', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ blocks })
  });
  return await res.json();
}
