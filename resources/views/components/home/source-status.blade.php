@props(['quote'])
<span class="home-source">{{ \App\Models\Quote::STATUSES[$quote->verification_status] }}</span>
