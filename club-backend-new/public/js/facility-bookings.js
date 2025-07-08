// Facility Booking Management System
class FacilityBookingManager {
    constructor() {
        this.bookings = [];
        this.facilities = ['Pickleball Court', 'Swimming Pool', 'Archery Range', 'Horse Riding Arena'];
        this.init();
    }

    init() {
        this.loadBookings();
        this.loadStatistics();
        this.setupEventListeners();
    }

    async loadBookings() {
        try {
            console.log('Loading facility bookings...');
            
            // Try to load from API first
            const response = await fetch('/api/facility-bookings');
            
            if (response.ok) {
                this.bookings = await response.json();
                console.log('Loaded bookings from API:', this.bookings);
            } else {
                // Fall back to sample data for demo
                this.bookings = this.getSampleBookings();
                console.log('Using sample booking data');
            }
            
            this.renderBookings();
            this.loadStatistics();
        } catch (error) {
            console.error('Error loading bookings:', error);
            // Use sample data as fallback
            this.bookings = this.getSampleBookings();
            this.renderBookings();
            this.loadStatistics();
        }
    }

    getSampleBookings() {
        return [
            {
                id: 1,
                user_name: "Alice Johnson",
                facility: "Pickleball Court",
                date: "2024-01-15",
                time: "10:00 AM",
                duration: "2 hours",
                status: "confirmed",
                phone: "555-0123",
                notes: "Court A preferred"
            },
            {
                id: 2,
                user_name: "Bob Smith",
                facility: "Swimming Pool",
                date: "2024-01-16",
                time: "2:00 PM",
                duration: "1 hour",
                status: "pending",
                phone: "555-0456",
                notes: "Lane swimming"
            },
            {
                id: 3,
                user_name: "Carol Davis",
                facility: "Archery Range",
                date: "2024-01-17",
                time: "9:00 AM",
                duration: "3 hours",
                status: "confirmed",
                phone: "555-0789",
                notes: "Beginner equipment needed"
            },
            {
                id: 4,
                user_name: "David Wilson",
                facility: "Horse Riding Arena",
                date: "2024-01-18",
                time: "4:00 PM",
                duration: "2 hours",
                status: "cancelled",
                phone: "555-0321",
                notes: "Horse riding lesson"
            },
            {
                id: 5,
                user_name: "Emma Brown",
                facility: "Pickleball Court",
                date: "2024-01-19",
                time: "11:00 AM",
                duration: "1.5 hours",
                status: "confirmed",
                phone: "555-0654",
                notes: "Court B preferred"
            }
        ];
    }

    renderBookings() {
        const tbody = document.querySelector('.bookings-table tbody');
        if (!tbody) {
            console.error('Bookings table body not found');
            return;
        }

        tbody.innerHTML = '';

        this.bookings.forEach(booking => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>
                    <div class="booking-info">
                        <strong>${booking.user_name}</strong>
                        <small>${booking.phone}</small>
                    </div>
                </td>
                <td>
                    <div class="facility-info">
                        <strong>${booking.facility}</strong>
                        <small>${booking.notes || 'No notes'}</small>
                    </div>
                </td>
                <td>
                    <div class="datetime-info">
                        <strong>${booking.date}</strong>
                        <small>${booking.time} (${booking.duration})</small>
                    </div>
                </td>
                <td>
                    <span class="status status-${booking.status}">
                        ${booking.status.charAt(0).toUpperCase() + booking.status.slice(1)}
                    </span>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="btn btn-sm btn-primary" onclick="facilityBookingManager.editBooking(${booking.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="facilityBookingManager.deleteBooking(${booking.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            `;
            tbody.appendChild(row);
        });
    }

    loadStatistics() {
        const totalBookings = this.bookings.length;
        const confirmedBookings = this.bookings.filter(b => b.status === 'confirmed').length;
        const pendingBookings = this.bookings.filter(b => b.status === 'pending').length;
        const todayBookings = this.bookings.filter(b => b.date === new Date().toISOString().split('T')[0]).length;

        // Update statistics display
        const totalEl = document.getElementById('totalBookings');
        const confirmedEl = document.getElementById('confirmedBookings');
        const pendingEl = document.getElementById('pendingBookings');
        const todayEl = document.getElementById('todayBookings');

        if (totalEl) totalEl.textContent = totalBookings;
        if (confirmedEl) confirmedEl.textContent = confirmedBookings;
        if (pendingEl) pendingEl.textContent = pendingBookings;
        if (todayEl) todayEl.textContent = todayBookings;
    }

    setupEventListeners() {
        // Modal close functionality
        const modal = document.getElementById('bookingModal');
        const closeBtn = document.querySelector('.close');
        const cancelBtn = document.getElementById('cancelBooking');

        if (closeBtn) {
            closeBtn.onclick = () => this.closeModal();
        }

        if (cancelBtn) {
            cancelBtn.onclick = () => this.closeModal();
        }

        if (modal) {
            window.onclick = (event) => {
                if (event.target === modal) {
                    this.closeModal();
                }
            };
        }

        // Form submission
        const form = document.getElementById('bookingForm');
        if (form) {
            form.onsubmit = (e) => this.handleFormSubmit(e);
        }

        // Populate facility dropdown
        this.populateFacilityDropdown();
    }

    populateFacilityDropdown() {
        const facilitySelect = document.getElementById('bookingFacility');
        if (facilitySelect) {
            facilitySelect.innerHTML = '<option value="">Select a facility...</option>';
            this.facilities.forEach(facility => {
                const option = document.createElement('option');
                option.value = facility;
                option.textContent = facility;
                facilitySelect.appendChild(option);
            });
        }
    }

    openAddBookingModal() {
        const modal = document.getElementById('bookingModal');
        const form = document.getElementById('bookingForm');
        
        if (form) {
            form.reset();
            document.getElementById('modalTitle').textContent = 'Add New Facility Booking';
            document.getElementById('bookingId').value = '';
        }
        
        if (modal) {
            modal.style.display = 'block';
        }
    }

    editBooking(bookingId) {
        const booking = this.bookings.find(b => b.id === bookingId);
        if (!booking) {
            alert('Booking not found');
            return;
        }

        // Populate form with booking data
        document.getElementById('bookingId').value = booking.id;
        document.getElementById('bookingUserName').value = booking.user_name;
        document.getElementById('bookingPhone').value = booking.phone;
        document.getElementById('bookingFacility').value = booking.facility;
        document.getElementById('bookingDate').value = booking.date;
        document.getElementById('bookingTime').value = booking.time;
        document.getElementById('bookingDuration').value = booking.duration;
        document.getElementById('bookingStatus').value = booking.status;
        document.getElementById('bookingNotes').value = booking.notes || '';

        document.getElementById('modalTitle').textContent = 'Edit Facility Booking';
        document.getElementById('bookingModal').style.display = 'block';
    }

    async deleteBooking(bookingId) {
        if (!confirm('Are you sure you want to delete this booking?')) {
            return;
        }

        try {
            const response = await fetch(`/api/facility-bookings/${bookingId}`, {
                method: 'DELETE'
            });

            if (response.ok) {
                this.bookings = this.bookings.filter(b => b.id !== bookingId);
                this.renderBookings();
                this.loadStatistics();
                alert('Booking deleted successfully');
            } else {
                // For sample data, just remove from local array
                this.bookings = this.bookings.filter(b => b.id !== bookingId);
                this.renderBookings();
                this.loadStatistics();
                alert('Booking deleted successfully (sample data)');
            }
        } catch (error) {
            console.error('Error deleting booking:', error);
            // For sample data, just remove from local array
            this.bookings = this.bookings.filter(b => b.id !== bookingId);
            this.renderBookings();
            this.loadStatistics();
            alert('Booking deleted successfully (sample data)');
        }
    }

    closeModal() {
        const modal = document.getElementById('bookingModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }

    async handleFormSubmit(e) {
        e.preventDefault();
        
        const formData = new FormData(e.target);
        const bookingData = {
            id: formData.get('bookingId') || Date.now(),
            user_name: formData.get('bookingUserName'),
            phone: formData.get('bookingPhone'),
            facility: formData.get('bookingFacility'),
            date: formData.get('bookingDate'),
            time: formData.get('bookingTime'),
            duration: formData.get('bookingDuration'),
            status: formData.get('bookingStatus'),
            notes: formData.get('bookingNotes')
        };

        // Validate required fields
        if (!bookingData.user_name || !bookingData.facility || !bookingData.date || !bookingData.time) {
            alert('Please fill in all required fields');
            return;
        }

        try {
            const isEdit = formData.get('bookingId');
            const url = isEdit ? `/api/facility-bookings/${bookingData.id}` : '/api/facility-bookings';
            const method = isEdit ? 'PUT' : 'POST';

            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(bookingData)
            });

            if (response.ok) {
                const result = await response.json();
                if (isEdit) {
                    const index = this.bookings.findIndex(b => b.id == bookingData.id);
                    if (index !== -1) {
                        this.bookings[index] = result;
                    }
                } else {
                    this.bookings.push(result);
                }
                
                this.renderBookings();
                this.loadStatistics();
                this.closeModal();
                alert(isEdit ? 'Booking updated successfully' : 'Booking created successfully');
            } else {
                // For sample data, just add/update local array
                if (isEdit) {
                    const index = this.bookings.findIndex(b => b.id == bookingData.id);
                    if (index !== -1) {
                        this.bookings[index] = bookingData;
                    }
                } else {
                    this.bookings.push(bookingData);
                }
                
                this.renderBookings();
                this.loadStatistics();
                this.closeModal();
                alert(isEdit ? 'Booking updated successfully (sample data)' : 'Booking created successfully (sample data)');
            }
        } catch (error) {
            console.error('Error saving booking:', error);
            alert('Error saving booking: ' + error.message);
        }
    }
}

// Global functions for HTML onclick handlers
function openAddBookingModal() {
    facilityBookingManager.openAddBookingModal();
}

// Initialize the facility booking manager when the page loads
let facilityBookingManager;
document.addEventListener('DOMContentLoaded', function() {
    facilityBookingManager = new FacilityBookingManager();
});
