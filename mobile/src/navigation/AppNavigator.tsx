import { NavigationContainer } from '@react-navigation/native';
import { createNativeStackNavigator } from '@react-navigation/native-stack';
import { LoadingView } from '../components/LoadingView';
import { useAuth } from '../context/AuthContext';
import { DaftarScreen } from '../screens/DaftarScreen';
import { DetailScreen } from '../screens/DetailScreen';
import { LoginScreen } from '../screens/LoginScreen';
import { PengaturanScreen } from '../screens/PengaturanScreen';

export type RootStackParamList = {
  Login: undefined;
  Daftar: undefined;
  Detail: { id: number };
  Pengaturan: undefined;
};

const Stack = createNativeStackNavigator<RootStackParamList>();

export function AppNavigator() {
  const { status } = useAuth();
  if (status === 'loading') return <LoadingView />;

  return (
    <NavigationContainer>
      <Stack.Navigator>
        {status === 'signedIn' ? (
          <>
            <Stack.Screen name="Daftar" component={DaftarScreen} />
            <Stack.Screen name="Detail" component={DetailScreen} options={{ title: 'Detail Permintaan' }} />
          </>
        ) : (
          <Stack.Screen name="Login" component={LoginScreen} options={{ title: 'Masuk' }} />
        )}
        {/* navigationKey: layar ini ditutup bila status login berubah */}
        <Stack.Screen name="Pengaturan" component={PengaturanScreen} navigationKey={status} />
      </Stack.Navigator>
    </NavigationContainer>
  );
}
