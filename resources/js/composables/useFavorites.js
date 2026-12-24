import { ref } from 'vue';

// Ключ для хранения избранных матчей в LocalStorage
const STORAGE_KEY = 'favoriteGameIds';

// Читаем список ID из LocalStorage (безопасно для SSR и битых данных)
const readFromStorage = () => {
    if (typeof window === 'undefined') {
        return [];
    }

    try {
        const raw = window.localStorage.getItem(STORAGE_KEY);
        if (!raw) {
            return [];
        }

        const parsed = JSON.parse(raw);

        return Array.isArray(parsed) ? parsed.map(String) : [];
    } catch {
        return [];
    }
};

// Общее реактивное состояние — все компоненты видят одни и те же избранные матчи
const favoriteIds = ref(readFromStorage());

const persist = () => {
    if (typeof window === 'undefined') {
        return;
    }

    try {
        window.localStorage.setItem(STORAGE_KEY, JSON.stringify(favoriteIds.value));
    } catch {
        // LocalStorage может быть недоступен (приватный режим, переполнение)
    }
};

export const isFavorite = (gameId) => favoriteIds.value.includes(String(gameId));

export const toggleFavorite = (gameId) => {
    const id = String(gameId);

    if (favoriteIds.value.includes(id)) {
        favoriteIds.value = favoriteIds.value.filter((item) => item !== id);
    } else {
        favoriteIds.value = [...favoriteIds.value, id];
    }

    persist();
};

export const useFavorites = () => ({
    favoriteIds,
    isFavorite,
    toggleFavorite,
});

// Синхронизация избранного между вкладками
if (typeof window !== 'undefined') {
    window.addEventListener('storage', (event) => {
        if (event.key === STORAGE_KEY) {
            favoriteIds.value = readFromStorage();
        }
    });
}
