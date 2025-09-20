<?php include 'header.php'; ?>



<div class="account-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- <h2>My account</h2> -->
        <div class="welcome-text">Welcome, John Doe</div>
        <ul class="menu" id="menuList">
            <li class="active" data-target="accountDetails">Account Details</li>
            <li data-target="changePassword">Change Password</li>
            <li data-target="myAddress">My Address</li>
            <li data-target="paymentDetails">Payment Details</li>
            <li data-target="orders">Orders</li>
        </ul>
    </div>

    <!-- Right Section -->
    <div class="main-content">
        <div id="accountDetails" class="content-section active">
            <div class="container">
                <div class="row">
                    <div class="addressBox">
                        <p class="addressTitle">Account Details</p>

                        <div class="addressRow">
                            <input type="text" placeholder="Name">
                            <input type="text" placeholder="Organization Name">
                        </div>

                        <div class="addressRow">
                            <input type="text" placeholder="Phone">
                            <input type="text" placeholder="Address">
                        </div>

                        <div class="addressRow">
                            <input type="text" placeholder="Pin Code">
                            <input type="text" placeholder="Country">
                        </div>

                        <div class="addressEle">
                            <button class="addressBtn">Update Profile</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="changePassword" class="content-section">
            <div class="container">
                <div class="row">
                    <div class="passwordBox">
                        <p class="passwordTitle">Change Password</p>

                        <div class="passwordEle">
                            <input type="password" placeholder="Current Password">
                        </div>

                        <div class="passwordEle">
                            <input type="password" placeholder="New Password">
                        </div>

                        <div class="passwordEle">
                            <input type="password" placeholder="Confirm New Password">
                        </div>

                        <div class="passwordEle">
                            <button class="passwordBtn">Update Password</button>
                        </div>

                        <!-- Note Section -->
                        <div class="passwordNote">
                            <p><strong>Note</strong></p>
                            <ul>
                                <li>Your new password must be at least 8 characters long.</li>
                                <li>It should include uppercase, lowercase, numbers, and special characters for better
                                    security.</li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div id="myAddress" class="content-section">
            <h3>Shipping Address</h3>
            <div class="container">
                <div class="row">
                    <!-- Saved Address Box -->
                    <div class="savedAddressBox">
                        <div class="savedHeader">
                            <p class="savedTitle">Saved Address</p>
                            <a href="#" class="editAddress">Edit</a>
                        </div>
                        <div class="savedContent">
                            <p><strong>City:</strong> Mumbai</p>
                            <p><strong>State:</strong> Maharashtra</p>
                            <p><strong>Country:</strong> India</p>
                            <p><strong>Zip Code:</strong> 400001</p>
                        </div>
                    </div>


                    <!-- Add New Address Form -->
                    <div class="addressBox">
                        <p class="addressTitle">Add New Address</p>

                        <div class="addressRow">
                            <input type="text" placeholder="City">
                            <input type="text" placeholder="State">
                        </div>

                        <div class="addressRow">
                            <input type="text" placeholder="Country">
                            <input type="text" placeholder="Zip Code">
                        </div>

                        <div class="addressEle">
                            <button class="addressBtn">Save </button>
                        </div>
                    </div>


                </div>
            </div>
        </div>

        <div id="paymentDetails" class="content-section">
            <h3>Payment Details</h3>
            <div class="container">
                <div class="row">

                    <!-- Saved Payment Box -->
                    <div class="savedAddressBox">
                        <div class="savedHeader">
                            <p class="savedTitle">Saved Card</p>
                            <a href="#" class="editAddress">Edit</a>
                        </div>
                        <div class="savedContent">
                            <p><strong>Card Holder:</strong> John Doe</p>
                            <p><strong>Card Number:</strong> **** **** **** 1234</p>
                            <p><strong>Expiry:</strong> 12/27</p>
                        </div>
                    </div>

                    <!-- Update Payment Form -->
                    <div class="paymentBox">
                        <p class="paymentTitle">Update Payment Details</p>

                        <div class="paymentEle">
                            <input type="text" placeholder="Card Holder Name">
                        </div>

                        <div class="paymentEle">
                            <input type="text" placeholder="Card Number">
                        </div>

                        <div class="paymentEle">
                            <input type="text" placeholder="Expiry Date (MM/YY)">
                        </div>

                        <div class="paymentEle">
                            <button class="paymentBtn">Update</button>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div id="orders" class="content-section">
            <div class="container orders-container">
                <h3 class="orders-title">Orders</h3>
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#7652</td>
                            <td>May 17, 2025</td>
                            <td>Completed</td>
                            <td>$94.00 for 1 item</td>
                            <td><button class="view-btn" onclick="toggleTrack(this)">View</button></td>
                        </tr>
                        <tr class="track-row" style="display: none;">
                            <td colspan="5">
                                
                                <div class="tracking-steps">
                                    <div class="step completed"><span class="icon">✔</span>
                                        <p>Order confirmed</p>
                                    </div>
                                    <div class="step completed"><span class="icon">👤</span>
                                        <p>Picked by courier</p>
                                    </div>
                                    <div class="step"><span class="icon">🚚</span>
                                        <p>On the way</p>
                                    </div>
                                    <div class="step"><span class="icon">📦</span>
                                        <p>Ready for pickup</p> 
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#9716</td>
                            <td>August 02, 2024</td>
                            <td>Cancelled</td>
                            <td>$17.00 for 1 item</td>
                            <td><button class="view-btn" onclick="toggleTrack(this)">View</button></td>
                        </tr>
                        <tr class="track-row" style="display: none;">
                            <td colspan="5">
                                
                                <div class="tracking-steps">
                                    <div class="step completed"><span class="icon">✔</span>
                                        <p>Order confirmed</p>
                                    </div>
                                    <div class="step completed"><span class="icon">👤</span>
                                        <p>Picked by courier</p>
                                    </div>
                                    <div class="step"><span class="icon">🚚</span>
                                        <p>On the way</p>
                                    </div>
                                    <div class="step"><span class="icon">📦</span>
                                        <p>Ready for pickup</p> 
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    const menuItems = document.querySelectorAll('#menuList li');
    const sections = document.querySelectorAll('.content-section');

    menuItems.forEach(item => {
        item.addEventListener('click', () => {

            menuItems.forEach(i => i.classList.remove('active'));
            item.classList.add('active');

            sections.forEach(sec => sec.classList.remove('active'));

            const target = item.getAttribute('data-target');
            document.getElementById(target).classList.add('active');
        });
    });



    function toggleTrack(button) {
        const row = button.closest("tr").nextElementSibling;
        row.style.display = row.style.display === "table-row" ? "none" : "table-row";
    }


</script>

<?php include 'footer.php'; ?>