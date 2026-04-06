<template>
    <div class="auth-container">
        <div class="auth-card">
            <h2>Register</h2>
            <form @submit.prevent="register">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" v-model="form.name" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" v-model="form.email" required>
                </div>
                <div class="form-group">
                    <label>National ID (Optional)</label>
                    <input type="text" v-model="form.national_id">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" v-model="form.password" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" v-model="form.password_confirmation" required>
                </div>
                <button type="submit" class="btn-submit" :disabled="loading">
                    {{ loading ? 'Registering...' : 'Register' }}
                </button>
            </form>
            <p class="auth-link">Already have an account? <router-link to="/login">Login</router-link></p>
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return {
            form: { name: '', email: '', national_id: '', password: '', password_confirmation: '' },
            loading: false
        };
    },
    methods: {
        async register() {
            this.loading = true;
            try {
                const response = await fetch('http://localhost:8000/api/register', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.form)
                });
                const data = await response.json();
                if (response.ok) {
                    localStorage.setItem('token', data.token);
                    localStorage.setItem('user', JSON.stringify(data.user));
                    this.$router.push('/elections');
                } else {
                    alert('Registration failed');
                }
            } catch (error) {
                alert('Error connecting to server');
            }
            this.loading = false;
        }
    }
};
</script>

<style scoped>
.auth-container { display: flex; justify-content: center; align-items: center; min-height: 80vh; }
.auth-card { background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
.auth-card h2 { text-align: center; color: #333; margin-bottom: 2rem; }
.form-group { margin-bottom: 1.5rem; }
.form-group label { display: block; margin-bottom: 0.5rem; color: #555; font-weight: 500; }
.form-group input { width: 100%; padding: 0.8rem; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem; }
.form-group input:focus { outline: none; border-color: #1e3c72; }
.btn-submit { width: 100%; padding: 1rem; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); border: none; border-radius: 8px; color: white; font-size: 1rem; font-weight: bold; cursor: pointer; }
.auth-link { text-align: center; margin-top: 1.5rem; color: #666; }
.auth-link a { color: #1e3c72; text-decoration: none; }
</style>
