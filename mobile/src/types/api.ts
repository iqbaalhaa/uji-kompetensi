import type { User } from './user';

export interface Meta {
  page: number;
  per_page: number;
  total: number;
}

export interface ApiSukses<T> {
  success: true;
  message: string;
  data: T;
  meta?: Meta;
}

export interface ApiGagal {
  success: false;
  message: string;
  errors?: Record<string, string[]>;
}

export interface LoginData {
  token: string;
  token_type: 'Bearer';
  user: User;
}
