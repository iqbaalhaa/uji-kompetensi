import AsyncStorage from '@react-native-async-storage/async-storage';
import { DEFAULT_API_URL } from '../config';

const KUNCI = 'api_url';

export async function ambilApiUrl(): Promise<string> {
  return (await AsyncStorage.getItem(KUNCI)) ?? DEFAULT_API_URL;
}

export async function simpanApiUrl(url: string): Promise<void> {
  await AsyncStorage.setItem(KUNCI, url);
}
