@push('styles')
    @vite('resources/css/Admin/dashboard/dashboard.css')
@endpush

@push('scripts')
    @vite('resources/js/Admin/dashboard/dashboard.js')
@endpush

<x-default-admin-layout :title="'Dashboard'">

    <div class="dashboard">
        <!-- Header -->
        <div class="dashboard-header">
            <h1>Welcome back, Admin!</h1>
            <p>Here's what's happening with your property management system today.</p>
        </div>

        <!-- Stats Cards -->
        <div class="dashboard-cards">
            <div class="card card-users">
                <div class="card-icon">
                    <i class="fa-solid fa-users"></i>
                </div>
                <h3>Users</h3>
                <p>Manage system users and permissions</p>
                <div class="card-stat">1,254</div>
                <div class="card-growth growth-positive">
                    <i class="fa-solid fa-arrow-up"></i>
                    <span>12.5% from last month</span>
                </div>
            </div>

            <div class="card card-products">
                <div class="card-icon">
                    <i class="fa-solid fa-box"></i>
                </div>
                <h3>Properties</h3>
                <p>Manage property listings and details</p>
                <div class="card-stat">342</div>
                <div class="card-growth growth-positive">
                    <i class="fa-solid fa-arrow-up"></i>
                    <span>8.2% from last month</span>
                </div>
            </div>

            <div class="card">
                <div class="card-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white;">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <h3>Revenue</h3>
                <p>Total revenue this month</p>
                <div class="card-stat">$24,580</div>
                <div class="card-growth growth-positive">
                    <i class="fa-solid fa-arrow-up"></i>
                    <span>15.3% from last month</span>
                </div>
            </div>

            <div class="card">
                <div class="card-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white;">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <h3>Pending Tasks</h3>
                <p>Tasks awaiting your attention</p>
                <div class="card-stat">18</div>
                <div class="card-growth growth-negative">
                    <i class="fa-solid fa-arrow-down"></i>
                    <span>3 from yesterday</span>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>Quick Statistics</h2>
            </div>
            <div class="stats-summary">
                <div class="stat-item">
                    <h4>Active Users</h4>
                    <div class="stat-value">842</div>
                    <div class="stat-change">+24 this week</div>
                </div>
                <div class="stat-item">
                    <h4>Property Views</h4>
                    <div class="stat-value">4,521</div>
                    <div class="stat-change">+312 this week</div>
                </div>
                <div class="stat-item">
                    <h4>Avg. Response Time</h4>
                    <div class="stat-value">2.4h</div>
                    <div class="stat-change">-0.8h from last week</div>
                </div>
                <div class="stat-item">
                    <h4>Customer Satisfaction</h4>
                    <div class="stat-value">94%</div>
                    <div class="stat-change">+2% from last month</div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>Recent Activity</h2>
                <a href="#">
                    View All
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            <table class="activity-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Action</th>
                        <th>Property</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="user-info">
                                <div class="user-avatar">JD</div>
                                <span>John Doe</span>
                            </div>
                        </td>
                        <td>Added new property</td>
                        <td>Luxury Villa</td>
                        <td>10 min ago</td>
                        <td><span class="status status-active">Active</span></td>
                    </tr>
                    <tr>
                        <td>
                            <div class="user-info">
                                <div class="user-avatar">AS</div>
                                <span>Alex Smith</span>
                            </div>
                        </td>
                        <td>Updated profile</td>
                        <td>-</td>
                        <td>25 min ago</td>
                        <td><span class="status status-active">Active</span></td>
                    </tr>
                    <tr>
                        <td>
                            <div class="user-info">
                                <div class="user-avatar">MJ</div>
                                <span>Maria Johnson</span>
                            </div>
                        </td>
                        <td>Payment received</td>
                        <td>Apartment 3B</td>
                        <td>1 hour ago</td>
                        <td><span class="status status-active">Active</span></td>
                    </tr>
                    <tr>
                        <td>
                            <div class="user-info">
                                <div class="user-avatar">RP</div>
                                <span>Robert Park</span>
                            </div>
                        </td>
                        <td>Requested support</td>
                        <td>Issue #452</td>
                        <td>2 hours ago</td>
                        <td><span class="status status-pending">Pending</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Quick Actions -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>Quick Actions</h2>
            </div>
            <div class="quick-actions">
                <a href="#" class="action-btn">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Add New User</span>
                </a>
                <a href="#" class="action-btn">
                    <i class="fa-solid fa-home"></i>
                    <span>Add Property</span>
                </a>
                <a href="#" class="action-btn">
                    <i class="fa-solid fa-file-invoice"></i>
                    <span>Generate Report</span>
                </a>
                <a href="#" class="action-btn">
                    <i class="fa-solid fa-gear"></i>
                    <span>System Settings</span>
                </a>
            </div>
        </div>
    </div>

</x-default-admin-layout>