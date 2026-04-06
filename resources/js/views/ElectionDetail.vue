<template>
    <div class="election-detail">
        <div v-if="election" class="content">
            <div class="election-info">
                <span class="status" :class="election.status">{{ election.status }}</span>
                <h1>{{ election.title }}</h1>
                <p>{{ election.description }}</p>
                <p class="dates">📅 {{ formatDate(election.start_date) }} - {{ formatDate(election.end_date) }}</p>
            </div>
            <div class="positions">
                <h2>Positions</h2>
                <div v-for="position in election.positions" :key="position.id" class="position-card">
                    <h3>{{ position.name }}</h3>
                    <div class="candidates">
                        <div v-for="candidate in position.candidates" :key="candidate.id" class="candidate-card">
                            <div class="candidate-info">
                                <h4>{{ candidate.user?.name }}</h4>
                                <p>{{ candidate.bio }}</p>
                            </div>
                            <button @click="selectCandidate(position.id, candidate.id)" 
                                    :class="{'selected': selectedVotes[position.id] === candidate.id}"
                                    class="btn-vote">
                                {{ selectedVotes[position.id] === candidate.id ? '✓ Selected' : 'Vote' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <button @click="submitVote" :disabled="!canVote || voting" class="btn-submit-vote">
                {{ voting ? 'Submitting...' : 'Submit Your Vote' }}
            </button>
        </div>
        <p v-else>Loading...</p>
    </div>
</template>

<script>
export default {
    data() {
        return {
            election: null,
            selectedVotes: {},
            voting: false,
            canVote: false
        };
    },
    mounted() {
        this.fetchElection();
    },
    methods: {
        async fetchElection() {
            const id = this.$route.params.id;
            const token = localStorage.getItem('token');
            const response = await fetch(`http://localhost:8000/api/elections/${id}`, {
                headers: token ? { 'Authorization': `Bearer ${token}` } : {}
            });
            this.election = await response.json();
            
            if (token) {
                const checkResponse = await fetch(`http://localhost:8000/api/elections/${id}/has-voted`, {
                    headers: { 'Authorization': `Bearer ${token}` }
                });
                const data = await checkResponse.json();
                this.canVote = !data.has_voted;
            }
        },
        selectCandidate(positionId, candidateId) {
            this.$set(this.selectedVotes, positionId, candidateId);
        },
        async submitVote() {
            const token = localStorage.getItem('token');
            if (!token) {
                this.$router.push('/login');
                return;
            }
            
            this.voting = true;
            const votes = Object.entries(this.selectedVotes).map(([position_id, candidate_id]) => ({
                position_id: parseInt(position_id),
                candidate_id
            }));

            try {
                await fetch(`http://localhost:8000/api/elections/${this.election.id}/vote`, {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${token}`
                    },
                    body: JSON.stringify({ votes })
                });
                alert('Vote submitted successfully!');
                this.$router.push('/results/' + this.election.id);
            } catch (e) {
                alert('Error submitting vote');
            }
            this.voting = false;
        },
        formatDate(date) { return new Date(date).toLocaleString(); }
    }
};
</script>

<style scoped>
.election-detail { max-width: 900px; margin: 0 auto; }
.election-info { background: white; padding: 2rem; border-radius: 15px; margin-bottom: 2rem; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
.status { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.85rem; font-weight: 500; }
.status.active { background: #e8f5e9; color: #2e7d32; }
.election-info h1 { color: #1e3c72; margin: 1rem 0; }
.election-info p { color: #666; }
.dates { color: #666; margin-top: 1rem; }
.positions h2 { color: #333; margin-bottom: 1.5rem; }
.position-card { background: white; padding: 1.5rem; border-radius: 15px; margin-bottom: 1.5rem; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
.position-card h3 { color: #1e3c72; margin-bottom: 1rem; }
.candidate-card { display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: #f8f9fa; border-radius: 10px; margin-bottom: 0.5rem; }
.candidate-info h4 { color: #333; margin-bottom: 0.3rem; }
.candidate-info p { color: #666; font-size: 0.9rem; }
.btn-vote { padding: 0.6rem 1.2rem; border-radius: 6px; border: 2px solid #1e3c72; background: white; color: #1e3c72; cursor: pointer; font-weight: 500; }
.btn-vote.selected { background: #1e3c72; color: white; }
.btn-submit-vote { width: 100%; padding: 1.2rem; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); border: none; border-radius: 10px; color: white; font-size: 1.1rem; font-weight: bold; cursor: pointer; }
.btn-submit-vote:disabled { opacity: 0.5; cursor: not-allowed; }
</style>
