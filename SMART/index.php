<?php


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartApartment - Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'blue-primary': '#1e40af',
                        'blue-secondary': '#3b82f6',
                        'blue-light': '#dbeafe',
                        'blue-dark': '#1e3a8a'
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav id="navbar" class="bg-white shadow-lg fixed w-full top-0 z-50 hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <div class="w-8 h-8 bg-blue-primary rounded-lg flex items-center justify-center mr-3">
                            <span class="text-white font-bold text-lg">🏢</span>
                        </div>
                        <span class="text-xl font-bold text-blue-primary">SmartApartment</span>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span id="user-info" class="text-gray-700 text-sm"></span>
                    <button onclick="logout()" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                        Logout
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Login Page -->
    <div id="login-page" class="min-h-screen gradient-bg flex items-center justify-center">
        <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-blue-primary rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-white text-2xl">🏢</span>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">SmartApartment</h1>
                <p class="text-gray-600 mt-2">Sign in to your account</p>
            </div>
            <form id="login-form" onsubmit="handleLogin(event)">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                    <input type="email" id="email" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-primary">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" id="password" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-primary">
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Role</label>
                    <select id="role" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-primary">
                        <option value="">Select Role</option>
                        <option value="tenant">Tenant</option>
                        <option value="manager">Manager</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <button type="submit" 
                        class="w-full bg-blue-primary hover:bg-blue-dark text-white font-bold py-3 px-4 rounded-lg transition-colors">
                    Sign In
                </button>
            </form>
        </div>
    </div> 

    <!-- Homepage/Dashboard -->
    <div id="homepage" class="hidden pt-20 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard</h1>
                <p class="text-gray-600">Welcome to your SmartApartment dashboard</p>
            </div>
            <div id="dashboard-stats" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            </div>
            <div id="dashboard-nav" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            </div>
            <div class="mt-8 bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Recent Activity</h2>
                <div id="recent-activity" class="space-y-3">
                </div>
            </div>
        </div>
    </div>

    <!-- Tenants Page -->
    <div id="tenants-page" class="hidden pt-20 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Tenant Management</h1>
                    <p class="text-gray-600 mb-4">Manage tenant information and accounts</p>
                    <button onclick="returnToDashboard()" 
                        class="bg-blue-primary hover:bg-blue-dark text-white px-6 py-3 rounded-lg font-semibold transition-colors inline-block">
                        ← Return to Dashboard
                    </button>
                </div>
                <div class="flex items-center space-x-4">
                    <button onclick="showAddTenantModal()" class="bg-blue-primary hover:bg-blue-dark text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                        Add New Tenant
                    </button>
                </div>
            </div>
            <div id="tenants-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            </div>
        </div>
    </div>

    <div id="add-tenant-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-8 w-full max-w-md">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Add New Tenant</h2>
            <form onsubmit="addTenant(event)">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Full Name</label>
                    <input type="text" id="tenant-name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-primary">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                    <input type="email" id="tenant-email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-primary">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Unit Number</label>
                    <input type="text" id="tenant-unit" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-primary">
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Monthly Rent</label>
                    <input type="number" id="tenant-rent" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-primary">
                </div>
                <div class="flex space-x-4">
                    <button type="button" onclick="closeModal('add-tenant-modal')" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-lg transition-colors">Cancel</button>
                    <button type="submit" class="flex-1 bg-blue-primary hover:bg-blue-dark text-white py-2 px-4 rounded-lg transition-colors">Add Tenant</button>
                </div>
            </form>
        </div>
    </div>

        <!-- Manager Page -->
    <div id="manager-page" class="hidden pt-20 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Manager Tools</h1>
                    <p class="text-gray-600 mb-4">Access management reports and controls</p>
                    <button onclick="returnToDashboard()" 
                        class="bg-blue-primary hover:bg-blue-dark text-white px-6 py-3 rounded-lg font-semibold transition-colors inline-block">
                        ← Return to Dashboard
                    </button>
                </div>
            </div>

            <!-- Manager content -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl shadow-lg p-6 card-hover">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Tenant Overview</h3>
                    <p class="text-gray-600">View total active tenants and rental summaries.</p>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6 card-hover">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Maintenance Summary</h3>
                    <p class="text-gray-600">Monitor maintenance request statistics.</p>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6 card-hover">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Announcement Control</h3>
                    <p class="text-gray-600">Post important announcements and notices.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Maintenance Page -->
    <div id="maintenance-page" class="hidden pt-20 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Maintenance Requests</h1>
                    <p class="text-gray-600 mb-4">Track and manage maintenance issues</p>
                    <button onclick="returnToDashboard()" 
                        class="bg-blue-primary hover:bg-blue-dark text-white px-6 py-3 rounded-lg font-semibold transition-colors inline-block">
                        ← Return to Dashboard
                    </button>
                </div>

                <div class="flex items-center space-x-4">
                    <button onclick="showMaintenanceModal()" 
                        class="bg-blue-primary hover:bg-blue-dark text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                        New Request
                    </button>
                </div>
            </div>

            <!-- Filter Buttons -->
            <div class="flex space-x-4 mb-6">
                <button onclick="filterMaintenance('all')" class="px-4 py-2 bg-blue-primary text-white rounded-lg text-sm">All</button>
                <button onclick="filterMaintenance('pending')" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm">Pending</button>
                <button onclick="filterMaintenance('in-progress')" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm">In Progress</button>
                <button onclick="filterMaintenance('completed')" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm">Completed</button>
            </div>

            <!-- Maintenance List -->
            <div id="maintenance-list" class="space-y-6">
            </div>
        </div>
    </div>

    <!-- Maintenance Modal -->
    <div id="maintenance-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-8 w-full max-w-md">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Submit Maintenance Request</h2>
            <form onsubmit="submitMaintenanceRequest(event)">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Issue Type</label>
                    <select id="maintenance-type" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-primary">
                        <option value="">Select Type</option>
                        <option value="plumbing">Plumbing</option>
                        <option value="electrical">Electrical</option>
                        <option value="hvac">HVAC</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Priority</label>
                    <select id="maintenance-priority" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-primary">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </div>
                <div class="mb-4">
                     <label class="block text-gray-700 text-sm font-bold mb-2">Attach picture</label>
                     <input type="file" id="issue-file" accept="image/*,.pdf,.doc,.docx"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-primary">
                     <p class="text-xs text-gray-500 mt-1">You can attach a picture, pdf or screenshot related to your issue.</p>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                    <textarea id="maintenance-description" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-primary" rows="4"></textarea>
                </div>
                <div class="flex space-x-4">
                    <button type="button" onclick="closeModal('maintenance-modal')" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-lg transition-colors">Cancel</button>
                    <button type="submit" class="flex-1 bg-blue-primary hover:bg-blue-dark text-white py-2 px-4 rounded-lg transition-colors">Submit</button>
                </div>
            </form>
        </div>
    </div>

        <!-- Payments Page -->
    <div id="payments-page" class="hidden pt-20 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Payment Tracking</h1>
                    <p class="text-gray-600 mb-4">Manage rent and utility payments</p>
                    <button onclick="returnToDashboard()" 
                        class="bg-blue-primary hover:bg-blue-dark text-white px-6 py-3 rounded-lg font-semibold transition-colors inline-block">
                        ← Return to Dashboard
                    </button>
                </div>
                <div class="flex items-center space-x-4">
                    <button onclick="showPaymentModal()" 
                        class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                        Make Payment
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Outstanding Balance</h2>
                <p id="outstanding-balance" class="text-3xl font-bold text-red-600">$2,500</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Upcoming Bills</h2>
                <div id="upcoming-bills" class="space-y-4">
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Payment History</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-gray-200 text-gray-600">
                                <th class="py-3 px-4">Date</th>
                                <th class="py-3 px-4">Type</th>
                                <th class="py-3 px-4">Amount</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Method</th>
                            </tr>
                        </thead>
                        <tbody id="payment-history"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div id="payment-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-8 w-full max-w-md">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Make a Payment</h2>
            <form onsubmit="processPayment(event)">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Payment Type</label>
                    <select id="payment-type" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-primary">
                        <option value="">Options</option>
                        <option value="rent">Rent</option>
                        <option value="utilities">Utilities</option>
                        <option value="late-fee">Late Fee</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Amount</label>
                    <input type="number" id="payment-amount" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-primary">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Payment Method</label>
                    <select id="payment-method" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-primary">
                        <option value="">Option</option>
                        <option value="Cash">Cash</option>
                        <option value="GCash">GCash</option>
                        <option value="Debit-card">Debit Card</option>
                        <option value="Credit-card">Credit Card</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Notes (optional)</label>
                    <textarea id="payment-notes" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-primary" rows="3"></textarea>
                </div>
                <div class="flex space-x-4">
                    <button type="button" onclick="closeModal('payment-modal')" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-lg transition-colors">Cancel</button>
                    <button type="submit" class="flex-1 bg-blue-primary hover:bg-blue-dark text-white py-2 px-4 rounded-lg transition-colors">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Utilities Page -->
    <div id="utilities-page" class="hidden pt-20 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Utilities Management</h1>
                    <p class="text-gray-600 mb-4">View your monthly utility usage and costs</p>
                    <button onclick="returnToDashboard()" 
                        class="bg-blue-primary hover:bg-blue-dark text-white px-6 py-3 rounded-lg font-semibold transition-colors inline-block">
                        ← Return to Dashboard
                    </button>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Utility History</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-gray-200 text-gray-600">
                                <th class="py-3 px-4">Month</th>
                                <th class="py-3 px-4">Electricity</th>
                                <th class="py-3 px-4">Water</th>
                                <th class="py-3 px-4">Gas</th>
                                <th class="py-3 px-4">Internet</th>
                                <th class="py-3 px-4">Total</th>
                            </tr>
                        </thead>
                        <tbody id="utility-history"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

        <!-- Announcements Page -->
    <div id="announcements-page" class="hidden pt-20 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Announcements</h1>
                    <p class="text-gray-600 mb-4">Stay updated with the latest community news</p>
                    <button onclick="returnToDashboard()" 
                        class="bg-blue-primary hover:bg-blue-dark text-white px-6 py-3 rounded-lg font-semibold transition-colors inline-block">
                        ← Return to Dashboard
                    </button>
                </div>

                <div class="flex items-center space-x-4">
                    <button id="new-announcement-btn" onclick="showAnnouncementModal()" 
                        class="hidden bg-blue-primary hover:bg-blue-dark text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                        New Announcement
                    </button>
                </div>
            </div>
            <div id="announcements-list" class="space-y-6">
            </div>
        </div>
    </div>

    <!-- Announcement Modal -->
    <div id="announcement-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-8 w-full max-w-md">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Post New Announcement</h2>
            <form onsubmit="postAnnouncement(event)">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Title</label>
                    <input type="text" id="announcement-title" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-primary">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Category</label>
                    <select id="announcement-category" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-primary">
                        <option value="general">General</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="event">Event</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Message</label>
                    <textarea id="announcement-message" required 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-primary"
                              rows="4"></textarea>
                </div>
                <div class="flex space-x-4">
                    <button type="button" onclick="closeModal('announcement-modal')" 
                            class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-lg transition-colors">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="flex-1 bg-blue-primary hover:bg-blue-dark text-white py-2 px-4 rounded-lg transition-colors">
                        Post
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="script.js"></script>
</body>
</html>

