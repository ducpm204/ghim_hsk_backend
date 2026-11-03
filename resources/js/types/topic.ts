export interface Topic {
  id: number;
  name: string;
  slug: string;
  description: string | null;
  active: boolean;
  sort_order: number;
  quizzes_count?: number;
}

export interface TopicOption {
  id: number;
  name: string;
  active: boolean;
}

export interface TopicFormData {
  name: string;
  slug: string;
  description: string;
  active: boolean;
  sort_order: number;
}
