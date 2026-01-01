<form class="home-service-booking-form" method="post">
     <h3>Home Booking Service</h3>
        <!-- Name -->
        <label for="hs_name">Name <span style="color:red">*</span></label>
        <input type="text" id="hs_name" name="hs_name" required>

        <!-- Email -->
        <label for="hs_email">Email <span style="color:red">*</span></label>
        <input type="email" id="hs_email" name="hs_email" required>

        <!-- Phone -->
        <label for="hs_phone">Phone <span style="color:red">*</span></label>
        <input type="text" id="hs_phone" name="hs_phone" required>

        <!-- Preferred Date -->
        <label for="hs_date">Preferred Date <span style="color:red">*</span></label>
        <input type="date" id="hs_date" name="hs_date" required>

        <!-- Preferred Time -->
        <label for="hs_time">Preferred Time</label>
        <input type="time" id="hs_time" name="hs_time">

        <!-- Address / Location -->
        <label for="hs_address">Address / Location <span style="color:red">*</span></label>
        <textarea id="hs_address" name="hs_address" rows="3" required></textarea>

        <!-- Notes / Additional Request -->
        <label for="hs_notes">Notes / Additional Request</label>
        <textarea id="hs_notes" name="hs_notes" rows="2"></textarea>

        <!-- Submit Button -->
        <input type="submit" name="hs_submit" value="Book Service">
    </form>