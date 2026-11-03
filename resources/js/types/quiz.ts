import type { TopicOption } from './topic';

export interface Quiz {
  id: number;
  host_id: number | null;
  topic_id: number | null;
  topic?: { id: number; name: string; slug: string } | null;
  title: string;
  meta_title: string | null;
  slug: string;
  summary: string | null;
  type: number;
  score: number;
  published: boolean;
  content: string | null;
  created_at: string;
  published_at: string | null;
  starts_at: string | null;
  ends_at: string | null;
  archived_at: string | null;
  host?: { id: number; user_name: string } | null;
  questions_count?: number;
  takes_count: number;
  metas?: { id: number; key: string; content: string | null }[];
  questions?: {
    id: number;
    content: string | null;
    active: boolean;
    score: number;
    answers: {
      id: number;
      content: string | null;
      active: boolean;
      correct: boolean;
    }[];
  }[];
}

export interface QuizFormProps {
  quiz?: Quiz;
  hosts: { id: number; user_name: string }[];
  topics: TopicOption[];
  timezone: string;
  indexUrl: string;
  questionsLocked?: boolean;
}

export interface QuizQuestionForm {
  id?: number;
  content: string;
  active: boolean;
  score: number;
  answers: { id?: number; content: string; correct: boolean }[];
}

export interface QuizFormData {
  host_id: string;
  topic_id: string;
  title: string;
  meta_title: string;
  slug: string;
  summary: string;
  type: number;
  published: boolean;
  starts_at: string;
  ends_at: string;
  content: string;
  level: string;
  hsk_version: string;
  questions: QuizQuestionForm[] | undefined;
}
