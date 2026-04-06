<template>
    <div class="app">
        <nav class="navbar">
            <div class="nav-brand">🗳️ Voting System</div>
            <div class="nav-links">
                <router-link to="/">Home</router-link>
                <router-link to="/elections">Elections</router-link>
                <router-link to="/results/1">Results</router-link>
                <template v-if="!isLoggedIn">
                    <router-link to="/login">Login</router-link>
                    <router-link to="/register">Register</router-link>
                </template>
                <template v-else>
                    <router-link to="/admin" v-if="user?.role === 'admin'">Admin</router-link>
                    <button @click="logout" class="btn-logout">Logout</button>
                </template>
            </div>
        </nav>
        <div class="main-content">
            <router-view />
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return {
            isLoggedIn: !!localStorage.getItem('token'),
            user: JSON.parse(localStorage.getItem('user') || '{}')
        };
    },
    watch: {
        '$route'() {
            this.isLoggedIn = !!localStorage.getItem('token');
            this.user = JSON.parse(localStorage.getItem('user') || '{}');
        }
    },
    methods: {
        logout() {
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            this.$router.push('/login');
        }
    }
};
</script>

<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; }
.navbar {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.nav-brand { color: white; font-size: 1.5rem; font-weight: bold; }
.nav-links { display: flex; gap: 1.5rem; align-items: center; }
.nav-links a { color: white; text-decoration: none; font-weight: 500; }
.btn-logout {
    background: rgba(255,255,255,0.2);
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 5px;
    color: white;
    cursor: pointer;
}
.main-content { padding: 2rem; max-width: 1400px; margin: 0 auto; }
</style>
