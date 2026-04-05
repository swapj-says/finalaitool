-- AI Tool Finder Database
-- Run this in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS ai_tool_finder CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ai_tool_finder;

-- Categories Table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    icon VARCHAR(10) NOT NULL,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- AI Tools Table
CREATE TABLE ai_tools (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category_id INT NOT NULL,
    description TEXT NOT NULL,
    website_url VARCHAR(500) NOT NULL,
    logo_emoji VARCHAR(10) DEFAULT '🤖',
    pricing VARCHAR(50) DEFAULT 'Freemium',
    is_featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Insert Categories
INSERT INTO categories (name, icon, description) VALUES
('Image Generation', '🎨', 'AI tools for generating and editing images'),
('Video Generation', '🎬', 'AI tools for creating and editing videos'),
('Text & Writing', '✍️', 'AI writing assistants and content generators'),
('Code Assistant', '💻', 'AI tools for coding and development'),
('Audio & Music', '🎵', 'AI tools for audio, voice, and music generation'),
('Chatbots & LLMs', '🧠', 'Conversational AI and large language models'),
('Productivity', '⚡', 'AI tools to boost productivity and workflow'),
('Search & Research', '🔍', 'AI-powered search and research tools'),
('3D & Animation', '🌐', '3D generation and animation AI tools'),
('Business & Marketing', '📊', 'AI tools for business and marketing'),
('Education', '📚', 'AI tools for learning and education'),
('Design & UI', '🖌️', 'AI tools for design and UI generation');

-- Image Generation Tools
INSERT INTO ai_tools (name, category_id, description, website_url, logo_emoji, pricing, is_featured) VALUES
('Midjourney', 1, 'The most popular AI image generator with stunning artistic results. Create photorealistic and artistic images from text prompts.', 'https://midjourney.com', '🎨', 'Paid', 1),
('DALL-E 3', 1, 'OpenAI powerful image generation model integrated into ChatGPT. Excellent prompt understanding.', 'https://openai.com/dall-e-3', '🖼️', 'Freemium', 1),
('Stable Diffusion', 1, 'Open-source AI image generator. Run locally or use online versions. Highly customizable.', 'https://stability.ai', '🌊', 'Free', 1),
('Adobe Firefly', 1, 'Adobe AI image generator trained on licensed images. Safe for commercial use.', 'https://firefly.adobe.com', '🔥', 'Freemium', 0),
('Leonardo AI', 1, 'Powerful AI art generator with fine-tuned models for game assets, concept art, and illustrations.', 'https://leonardo.ai', '🦁', 'Freemium', 0),
('Ideogram', 1, 'AI image generator excellent at text rendering within images. Great for logos and posters.', 'https://ideogram.ai', '💡', 'Freemium', 0),
('Canva AI', 1, 'Integrated AI image tools within Canva design platform. Easy to use for non-designers.', 'https://canva.com', '🎭', 'Freemium', 0),
('Flux', 1, 'State-of-the-art open image synthesis model by Black Forest Labs. Exceptional quality.', 'https://blackforestlabs.ai', '⚡', 'Freemium', 0);

-- Video Generation Tools
INSERT INTO ai_tools (name, category_id, description, website_url, logo_emoji, pricing, is_featured) VALUES
('Sora', 2, 'OpenAI groundbreaking video generation model. Create realistic videos from text descriptions up to 1 minute.', 'https://sora.com', '🌀', 'Paid', 1),
('Higgsfield AI', 2, 'Advanced AI video generation with character consistency and cinematic quality output.', 'https://higgsfield.ai', '🎬', 'Freemium', 1),
('Veo 3', 2, 'Google DeepMind latest video generation model with incredible realism and audio generation capabilities.', 'https://deepmind.google/technologies/veo', '🎥', 'Limited', 1),
('Runway ML', 2, 'Professional AI video creation and editing platform. Gen-3 Alpha produces cinematic videos.', 'https://runwayml.com', '🛫', 'Freemium', 1),
('Kling AI', 2, 'Chinese AI video generator with excellent motion consistency. Produces 5-10 second videos.', 'https://klingai.com', '🎞️', 'Freemium', 0),
('Luma Dream Machine', 2, 'Fast and high-quality AI video generation from text or images. Great for product videos.', 'https://lumalabs.ai', '🌙', 'Freemium', 0),
('Pika Labs', 2, 'AI video generation with unique effects and animations. Simple to use interface.', 'https://pika.art', '⚡', 'Freemium', 0),
('HeyGen', 2, 'AI avatar video creation for business. Create talking head videos with AI avatars.', 'https://heygen.com', '👤', 'Freemium', 0),
('Invideo AI', 2, 'AI-powered video creation platform for marketing and social media content.', 'https://invideo.io', '📹', 'Freemium', 0);

-- Text & Writing Tools
INSERT INTO ai_tools (name, category_id, description, website_url, logo_emoji, pricing, is_featured) VALUES
('ChatGPT', 3, 'OpenAI flagship conversational AI. Write, edit, summarize, and create content with GPT-4.', 'https://chatgpt.com', '💬', 'Freemium', 1),
('Claude', 3, 'Anthropic AI assistant known for thoughtful, nuanced responses and long context understanding.', 'https://claude.ai', '🤖', 'Freemium', 1),
('Jasper AI', 3, 'AI writing platform for marketing copy, blog posts, and business content at scale.', 'https://jasper.ai', '✨', 'Paid', 0),
('Copy.ai', 3, 'AI copywriting tool for marketing teams. Generate ads, emails, and social media content.', 'https://copy.ai', '📝', 'Freemium', 0),
('Grammarly', 3, 'AI writing assistant for grammar, style, and tone. Works across all writing platforms.', 'https://grammarly.com', '✅', 'Freemium', 0),
('Notion AI', 3, 'AI integrated into Notion workspace for writing, summarizing, and organizing notes.', 'https://notion.so', '📓', 'Freemium', 0);

-- Code Assistant Tools
INSERT INTO ai_tools (name, category_id, description, website_url, logo_emoji, pricing, is_featured) VALUES
('GitHub Copilot', 4, 'AI pair programmer by GitHub. Code completion and generation directly in your IDE.', 'https://github.com/features/copilot', '🐙', 'Paid', 1),
('Cursor', 4, 'AI-first code editor built on VS Code. Chat with your codebase and generate code.', 'https://cursor.sh', '🖱️', 'Freemium', 1),
('Replit AI', 4, 'AI coding assistant integrated into Replit. Build, debug, and deploy code online.', 'https://replit.com', '♻️', 'Freemium', 0),
('Tabnine', 4, 'AI code completion that learns from your codebase. Supports all major languages.', 'https://tabnine.com', '🔮', 'Freemium', 0),
('Codeium', 4, 'Free AI code completion and chat for developers. Works in 70+ languages.', 'https://codeium.com', '💎', 'Free', 0),
('v0 by Vercel', 4, 'AI UI generator that creates React components from text descriptions.', 'https://v0.dev', '🚀', 'Freemium', 0);

-- Audio & Music Tools
INSERT INTO ai_tools (name, category_id, description, website_url, logo_emoji, pricing, is_featured) VALUES
('Suno AI', 5, 'Create full songs with vocals and instruments from text prompts. Viral music generation.', 'https://suno.ai', '🎵', 'Freemium', 1),
('Udio', 5, 'High-quality AI music generation with excellent audio quality and style control.', 'https://udio.com', '🎶', 'Freemium', 1),
('ElevenLabs', 5, 'Ultra-realistic AI voice cloning and text-to-speech. Industry-leading voice AI.', 'https://elevenlabs.io', '🔊', 'Freemium', 1),
('Mubert', 5, 'AI-generated royalty-free music for content creators and developers.', 'https://mubert.com', '🎸', 'Freemium', 0),
('Adobe Podcast', 5, 'AI audio enhancement for podcasters. Remove noise and enhance voice quality.', 'https://podcast.adobe.com', '🎙️', 'Free', 0);

-- Chatbots & LLMs
INSERT INTO ai_tools (name, category_id, description, website_url, logo_emoji, pricing, is_featured) VALUES
('Gemini', 6, 'Google most capable AI model family. Multimodal with text, images, audio, and code.', 'https://gemini.google.com', '♊', 'Freemium', 1),
('Grok', 6, 'xAI conversational AI with real-time internet access and bold personality.', 'https://grok.com', '🤪', 'Freemium', 1),
('Meta AI', 6, 'Meta powerful Llama-based AI assistant available on WhatsApp, Instagram, and web.', 'https://meta.ai', '💙', 'Free', 0),
('Perplexity AI', 6, 'AI-powered search engine with cited answers and conversational follow-ups.', 'https://perplexity.ai', '🔍', 'Freemium', 0),
('Mistral', 6, 'European open-source LLM provider with excellent performance and privacy focus.', 'https://mistral.ai', '🌪️', 'Freemium', 0);

-- Productivity Tools
INSERT INTO ai_tools (name, category_id, description, website_url, logo_emoji, pricing, is_featured) VALUES
('Zapier AI', 7, 'Automate workflows with AI. Connect 6000+ apps and create AI-powered automations.', 'https://zapier.com', '⚡', 'Freemium', 1),
('Make.com', 7, 'Visual automation platform with AI capabilities. Build complex workflows easily.', 'https://make.com', '🔧', 'Freemium', 0),
('Microsoft Copilot', 7, 'AI integrated across Microsoft 365. Word, Excel, PowerPoint, and Teams automation.', 'https://copilot.microsoft.com', '🪟', 'Paid', 0),
('Otter.ai', 7, 'AI meeting transcription and summary tool. Works with Zoom, Teams, and Google Meet.', 'https://otter.ai', '🦦', 'Freemium', 0),
('Reclaim AI', 7, 'AI calendar assistant that automatically schedules tasks and protects focus time.', 'https://reclaim.ai', '📅', 'Freemium', 0);

-- Search & Research Tools
INSERT INTO ai_tools (name, category_id, description, website_url, logo_emoji, pricing, is_featured) VALUES
('Perplexity Pro', 8, 'Advanced AI search with deeper research, file uploads, and better accuracy.', 'https://perplexity.ai', '🔍', 'Paid', 1),
('Consensus', 8, 'AI search engine for scientific research. Find evidence-based answers from papers.', 'https://consensus.app', '📊', 'Freemium', 0),
('Elicit', 8, 'AI research assistant for literature review. Automate parts of research workflow.', 'https://elicit.com', '📑', 'Freemium', 0),
('You.com', 8, 'AI-powered search engine with apps and customizable search modes.', 'https://you.com', '🔎', 'Free', 0);

-- 3D & Animation Tools
INSERT INTO ai_tools (name, category_id, description, website_url, logo_emoji, pricing, is_featured) VALUES
('Spline AI', 9, 'AI-powered 3D design tool for creating 3D objects and scenes in the browser.', 'https://spline.design', '🌐', 'Freemium', 1),
('Meshy AI', 9, 'Text to 3D model generation with textures. Perfect for game developers.', 'https://meshy.ai', '🎮', 'Freemium', 1),
('Tripo3D', 9, 'Fast AI 3D model generation from text or image input. Professional quality output.', 'https://tripo3d.ai', '🏗️', 'Freemium', 0),
('Luma AI Genie', 9, 'High-quality 3D asset generation from text prompts for games and VFX.', 'https://lumalabs.ai/genie', '🌟', 'Freemium', 0);

-- Business & Marketing Tools
INSERT INTO ai_tools (name, category_id, description, website_url, logo_emoji, pricing, is_featured) VALUES
('HubSpot AI', 10, 'AI features across HubSpot CRM, marketing, sales, and customer service platform.', 'https://hubspot.com', '🧡', 'Freemium', 1),
('Salesforce Einstein', 10, 'AI integrated into Salesforce CRM for predictive analytics and automation.', 'https://salesforce.com/products/einstein', '⚡', 'Paid', 0),
('AdCreative.ai', 10, 'AI ad creative generation for social media and Google Ads. High-converting designs.', 'https://adcreative.ai', '📢', 'Paid', 0),
('Surfer SEO', 10, 'AI SEO content optimization tool. Analyze top pages and optimize your content.', 'https://surferseo.com', '🏄', 'Paid', 0);

-- Education Tools
INSERT INTO ai_tools (name, category_id, description, website_url, logo_emoji, pricing, is_featured) VALUES
('Khan Academy Khanmigo', 11, 'AI tutor by Khan Academy. Personalized learning for students of all ages.', 'https://khanacademy.org/khan-labs', '🎓', 'Free', 1),
('Duolingo Max', 11, 'AI-powered language learning with roleplay and explanation features using GPT-4.', 'https://duolingo.com', '🦜', 'Paid', 0),
('Photomath', 11, 'AI math problem solver. Take a photo of a math problem and get step-by-step solution.', 'https://photomath.com', '📐', 'Freemium', 0),
('Quizlet AI', 11, 'AI-powered study tools with personalized quizzes and learning paths.', 'https://quizlet.com', '📚', 'Freemium', 0);

-- Design & UI Tools
INSERT INTO ai_tools (name, category_id, description, website_url, logo_emoji, pricing, is_featured) VALUES
('Figma AI', 12, 'AI features in Figma for auto-layout, design suggestions, and content generation.', 'https://figma.com', '🎯', 'Freemium', 1),
('Framer AI', 12, 'AI website builder. Generate entire website sections from text descriptions.', 'https://framer.com', '🖼️', 'Freemium', 1),
('Uizard', 12, 'Transform hand-drawn sketches and screenshots into editable UI designs with AI.', 'https://uizard.io', '✏️', 'Freemium', 0),
('Locofy.ai', 12, 'Convert Figma designs to production-ready frontend code with AI.', 'https://locofy.ai', '🚂', 'Freemium', 0);
