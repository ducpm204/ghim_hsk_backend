import type { Quiz } from './quiz';

export interface Paginated<T> {
  data: T[];
  current_page: number;
  last_page: number;
  total: number;
  from: number | null;
  to: number | null;
}

export interface AdminTake {
  id: number;
  user_id: number;
  quiz_id: number;
  status: string;
  score: number;
  created_at: string;
  started_at: string | null;
  finished_at: string | null;
  user: { id: number; user_name: string; email: string };
  quiz: Pick<Quiz, 'id' | 'title' | 'archived_at' | 'questions'>;
  answers?: {
    id: number;
    question_id: number;
    answer_id: number;
    active: boolean;
  }[];
}
