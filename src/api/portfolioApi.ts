/**
 * Tiny client for the PHP portfolio API.
 *
 * In dev, requests go through Vite's proxy to http://127.0.0.1:8000.
 * In production, requests are same-origin (the React build is served from the same host
 * as the PHP backend, or you can set VITE_API_BASE_URL at build time).
 */

const BASE: string = (import.meta.env.VITE_API_BASE_URL as string | undefined) ?? "";

export interface ApiEducation {
  id: number;
  degree: string;
  institution: string;
  field_of_study: string | null;
  year_start: string | null;
  year_end: string | null;
  grade: string | null;
  description: string | null;
  sort_order: number;
}

export interface ApiSkill {
  id: number;
  name: string;
  category: string | null;
  icon: string | null;
  proficiency: number;
  description: string | null;
  sort_order: number;
}

export interface ApiProject {
  id: number;
  title: string;
  slug: string;
  category: string;
  short_description: string | null;
  description: string | null;
  image: string | null;
  image_alt: string | null;
  image_url: string | null;
  external_url: string | null;
  video_url: string | null;
  client: string | null;
  is_featured: number;
  sort_order: number;
}

export interface ApiHero {
  id: number;
  headline: string;
  subheadline: string | null;
  tagline: string | null;
  background_image: string | null;
  background_image_url: string | null;
  background_alt: string | null;
  cta_label: string | null;
  cta_url: string | null;
  is_active: number;
}

export interface ApiProfile {
  id: number;
  full_name: string;
  profession: string | null;
  bio: string | null;
  short_intro: string | null;
  email: string | null;
  phone: string | null;
  location: string | null;
  avatar: string | null;
  avatar_url: string | null;
  avatar_alt: string | null;
  resume_url: string | null;
  years_experience: number | null;
}

export interface ApiSocialLink {
  id: number;
  platform: string;
  label: string | null;
  url: string;
  icon: string | null;
  is_active: number;
  sort_order: number;
}

async function getJson<T>(path: string): Promise<T> {
  const res = await fetch(`${BASE}${path}`, {
    headers: { Accept: "application/json" },
  });
  if (!res.ok) throw new Error(`API ${path} failed: ${res.status}`);
  const body = (await res.json()) as { data: T };
  return body.data;
}

export const portfolioApi = {
  hero:      () => getJson<ApiHero | null>("/api/hero"),
  profile:   () => getJson<ApiProfile | null>("/api/profile"),
  projects:  () => getJson<ApiProject[]>("/api/projects"),
  skills:    () => getJson<ApiSkill[]>("/api/skills"),
  education: () => getJson<ApiEducation[]>("/api/education"),
  social:    () => getJson<ApiSocialLink[]>("/api/social"),
};
