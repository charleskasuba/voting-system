<template>
    <div class="admin-page">
        <h1>🛠️ Admin Dashboard</h1>
        <div class="admin-section">
            <h2>Create New Election</h2>
            <form @submit.prevent="createElection" class="election-form">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" v-model="form.title" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea v-model="form.description" rows="3"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Start Date</label>
                        <input type="datetime-local" v-model="form.start_date" required>
                    </div>
                    <div class="form-group">
                        <label>End Date</label>
                        <input type="datetime-local" v-model="form.end_date" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" v-model="form.is_public"> Public Election
                    </label>
                </div>
                <button type="submit" class="btn-submit">Create Election</button>
            </form>
        </div>
        
        <div class="admin-section">
            <h2>Manage Elections</h2>
            <div class="elections-list">
                <div v-for="election in elections" :key="election.id" class="election-item">
                    <div class="election-info">
                        <h3>{{ election.title }}</h3>
                        <span class="status" :class="election.status">{{ election.status }}</span>
                    </div>
                    <div class="election-actions">
                        <button @click="publishElection(election.id)" v-if="election.status === 'draft'" class="btn-publish">Publish</button>
                        <button @click="viewResults(election.id)" class="btn-results">View Results</button>
                        <button @click="deleteElection(election.id)" class="btn-delete">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return {
            form: { title: '', description: '', start_date: '', end_date: '', is_public: true },
            elections: []
        };
    },
    mounted() {
        this.fetchElections();
    },
    methods: {
        async fetchElections() {
            const token = localStorage.getItem('token');
            const response = await fetch('http://localhost:8000/api/admin/elections', {
                headers: { 'Authorization': `Bearer ${token}` }
            });
            this.elections = await response.json();
        },
        async createElection() {
            const token = localStorage.getItem('token');
            await fetch('http://localhost:8000/api/admin/elections', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify(this.form)
            });
            this.form = { title: '', description: '', start_date: '', end_date: '', is_public: true };
            this.fetchElections();
        },
        async publishElection(id) {
            const token = localStorage.getItem('token');
            await fetch(`http://localhost:8000/api/admin/elections/${id}/publish`, {
                method: 'POST',
                headers: { 'Authorization': `Bearer ${token}` }
            });
            this.fetchElections();
        },
        viewResults(id) {
            this.$router.push('/results/' + id);
        },
        async deleteElection(id) {
            if (!confirm('Are you sure?')) return;
            const token = localStorage.getItem('token');
            await fetch(`http://localhost:8000/api/admin/elections/${id}`, {
                method: 'DELETE',
                headers: { 'Authorization': `Bearer ${token}` }
            });
            this.fetchElections();
        }
    }
};
</script>

<style scoped>
.admin-page { max-width: 900px; margin: 0 auto; }
.admin-page h1 { color: #1e3c72; margin-bottom: 2rem; }
.admin-section { background: white; padding: 2rem; border-radius: 15px; margin-bottom: 2rem; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
.admin-section h2 { color: #333; margin-bottom: 1.5rem; }
.form-group { margin-bottom: 1rem; }
.form-group label { display: block; margin-bottom: 0.5rem; font-weight: 500; }
.form-group input, .form-group textarea { width: 100%; padding: 0.8rem; border: 2px solid #e0e0e0; border-radius: 8px; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.btn-submit { width: 100%; padding: 1rem; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); border: none; border-radius: 8px; color: white; font-weight: bold; cursor: pointer; }
.election-item { display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: #f8f9fa; border-radius: 10px; margin-bottom: 0.5rem; }
.election-info { display: flex; align-items: center; gap: 1rem; }
.election-info h3 { color: #333; }
.status { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem; }
.status.active { background: #e8f5e9; color: #2e7d32; }
.status.draft { background: #fff3e0; color: #ef6c00; }
.election-actions { display: flex; gap: 0.5rem; }
.btn-publish, .btn-results, .btn-delete { padding: 0.5rem 1rem; border-radius: 6px; border: none; cursor: pointer; font-size: 0.9rem; }
.btn-publish { background: #4caf50; color: white; }
.btn-results { background: #2196f3; color: white; }
.btn-delete { background: #f44336; color: white; }
</style>
