import { Head } from '@inertiajs/react';
import AdminLayout from '@/layouts/AdminLayout';

interface Stats {
  totalUsers: number;
  activeUsers: number;
  suspendedUsers: number;
  pendingUsers: number;
  roles: {
    admin: number;
    editor: number;
    user: number;
  };
}

interface RecentUser {
  id: number;
  name: string;
  email: string;
  role: string;
  status: string;
  created_at: string;
}

interface MonthlyTrend {
  month: string;
  users: number;
}

interface DashboardProps {
  stats: Stats;
  recentUsers: RecentUser[];
  monthlyGrowth: MonthlyTrend[];
}

export default function Index({
  stats,
  recentUsers,
  monthlyGrowth,
}: DashboardProps) {
  // Generate SVG area chart points dynamically based on monthlyGrowth
  const maxVal = Math.max(...monthlyGrowth.map((d) => d.users), 10);
  const chartHeight = 160;
  const chartWidth = 500;
  const points = monthlyGrowth
    .map((d, i) => {
      const x = (i / (monthlyGrowth.length - 1)) * chartWidth;
      const y = chartHeight - (d.users / maxVal) * (chartHeight - 20) - 10;

      return `${x},${y}`;
    })
    .join(' ');

  const fillPoints = `0,${chartHeight} ${points} ${chartWidth},${chartHeight}`;

  return (
    <>
      <Head title="Admin Dashboard" />

      <div className="space-y-4">
        {/* Heading */}
        <div>
          <h1 className="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
            Dashboard Overview
          </h1>
        </div>

        {/* Stats grid */}
        <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
          {/* Card 1 */}
          <div className="relative overflow-hidden rounded-xl border border-zinc-200 bg-white p-6 shadow-sm transition-all hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900">
            <div className="flex items-center justify-between">
              <span className="text-xs font-semibold text-zinc-500 dark:text-zinc-400">
                Total Registered Users
              </span>
              <div className="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-light text-brand dark:bg-brand-light">
                <svg
                  className="h-4 w-4"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  strokeWidth="2.5"
                >
                  <path
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
                  />
                </svg>
              </div>
            </div>
            <div className="mt-4">
              <span className="text-3xl font-bold tracking-tight text-zinc-950 dark:text-white">
                {stats.totalUsers}
              </span>
              <div className="mt-1 flex items-center gap-1.5 text-xs text-brand">
                <svg
                  className="h-3 w-3"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  strokeWidth="3"
                >
                  <path
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    d="M5 10l7-7m0 0l7 7m-7-7v18"
                  />
                </svg>
                <span className="font-semibold">+14.2%</span>
                <span className="text-zinc-500 dark:text-zinc-500">
                  vs last month
                </span>
              </div>
            </div>
            <div className="absolute right-0 bottom-0 h-1.5 w-full bg-brand-light" />
          </div>

          {/* Card 2 */}
          <div className="relative overflow-hidden rounded-xl border border-zinc-200 bg-white p-6 shadow-sm transition-all hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900">
            <div className="flex items-center justify-between">
              <span className="text-xs font-semibold text-zinc-500 dark:text-zinc-400">
                Active Accounts
              </span>
              <div className="flex h-8 w-8 items-center justify-center rounded-lg bg-teal-500/10 text-teal-600 dark:bg-teal-500/20 dark:text-teal-400">
                <svg
                  className="h-4 w-4"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  strokeWidth="2.5"
                >
                  <path
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                  />
                </svg>
              </div>
            </div>
            <div className="mt-4">
              <span className="text-3xl font-bold tracking-tight text-zinc-950 dark:text-white">
                {stats.activeUsers}
              </span>
              <div className="mt-1 flex items-center gap-1.5 text-xs text-teal-600 dark:text-teal-400">
                <span className="font-semibold">
                  {stats.totalUsers > 0
                    ? Math.round((stats.activeUsers / stats.totalUsers) * 100)
                    : 0}
                  %
                </span>
                <span className="text-zinc-500 dark:text-zinc-500">
                  active status ratio
                </span>
              </div>
            </div>
            <div className="absolute right-0 bottom-0 h-1.5 w-full bg-teal-500/10" />
          </div>

          {/* Card 3 */}
          <div className="relative overflow-hidden rounded-xl border border-zinc-200 bg-white p-6 shadow-sm transition-all hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900">
            <div className="flex items-center justify-between">
              <span className="text-xs font-semibold text-zinc-500 dark:text-zinc-400">
                Pending Approval
              </span>
              <div className="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-500/10 text-amber-600 dark:bg-amber-500/20 dark:text-amber-400">
                <svg
                  className="h-4 w-4"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  strokeWidth="2.5"
                >
                  <path
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                  />
                </svg>
              </div>
            </div>
            <div className="mt-4">
              <span className="text-3xl font-bold tracking-tight text-zinc-950 dark:text-white">
                {stats.pendingUsers}
              </span>
              <div className="mt-1 flex items-center gap-1.5 text-xs text-amber-600 dark:text-amber-400">
                <span className="font-semibold">Requires Action</span>
              </div>
            </div>
            <div className="absolute right-0 bottom-0 h-1.5 w-full bg-amber-500/10" />
          </div>

          {/* Card 4 */}
          <div className="relative overflow-hidden rounded-xl border border-zinc-200 bg-white p-6 shadow-sm transition-all hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900">
            <div className="flex items-center justify-between">
              <span className="text-xs font-semibold text-zinc-500 dark:text-zinc-400">
                Suspended Users
              </span>
              <div className="flex h-8 w-8 items-center justify-center rounded-lg bg-red-500/10 text-red-600 dark:bg-red-500/20 dark:text-red-400">
                <svg
                  className="h-4 w-4"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  strokeWidth="2.5"
                >
                  <path
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"
                  />
                </svg>
              </div>
            </div>
            <div className="mt-4">
              <span className="text-3xl font-bold tracking-tight text-zinc-950 dark:text-white">
                {stats.suspendedUsers}
              </span>
              <div className="mt-1 flex items-center gap-1.5 text-xs text-red-600 dark:text-red-400">
                <span className="font-semibold">Restrictions Enforced</span>
              </div>
            </div>
            <div className="absolute right-0 bottom-0 h-1.5 w-full bg-red-500/10" />
          </div>
        </div>

        {/* Charts and Lists Grid */}
        <div className="grid gap-6 lg:grid-cols-3">
          {/* Chart Card */}
          <div className="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm lg:col-span-2 dark:border-zinc-800 dark:bg-zinc-900">
            <h2 className="text-base font-semibold text-zinc-900 dark:text-white">
              User Ingestion Trend
            </h2>
            <p className="text-xs text-zinc-500 dark:text-zinc-400">
              Monthly breakdown of overall registered accounts.
            </p>

            <div className="mt-6 flex h-48 items-end justify-center">
              <svg
                className="h-full w-full overflow-visible"
                viewBox={`0 0 ${chartWidth} ${chartHeight}`}
                preserveAspectRatio="none"
              >
                <defs>
                  <linearGradient
                    id="chartGradient"
                    x1="0"
                    y1="0"
                    x2="0"
                    y2="1"
                  >
                    <stop
                      offset="0%"
                      stopColor="var(--brand-color)"
                      stopOpacity="0.25"
                    />
                    <stop
                      offset="100%"
                      stopColor="var(--brand-color)"
                      stopOpacity="0.0"
                    />
                  </linearGradient>
                </defs>
                {/* Grid lines */}
                <line
                  x1="0"
                  y1="40"
                  x2={chartWidth}
                  y2="40"
                  stroke="currentColor"
                  className="text-zinc-100 dark:text-zinc-800/50"
                  strokeWidth="1"
                  strokeDasharray="4"
                />
                <line
                  x1="0"
                  y1="80"
                  x2={chartWidth}
                  y2="80"
                  stroke="currentColor"
                  className="text-zinc-100 dark:text-zinc-800/50"
                  strokeWidth="1"
                  strokeDasharray="4"
                />
                <line
                  x1="0"
                  y1="120"
                  x2={chartWidth}
                  y2="120"
                  stroke="currentColor"
                  className="text-zinc-100 dark:text-zinc-800/50"
                  strokeWidth="1"
                  strokeDasharray="4"
                />

                {/* Filled path */}
                <polygon points={fillPoints} fill="url(#chartGradient)" />

                {/* Main line */}
                <polyline
                  fill="none"
                  stroke="var(--brand-color)"
                  strokeWidth="3"
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  points={points}
                />

                {/* Interactive circles */}
                {monthlyGrowth.map((d, i) => {
                  const x = (i / (monthlyGrowth.length - 1)) * chartWidth;
                  const y =
                    chartHeight - (d.users / maxVal) * (chartHeight - 20) - 10;

                  return (
                    <g key={d.month} className="group/dot">
                      <circle
                        cx={x}
                        cy={y}
                        r="5"
                        fill="var(--brand-color)"
                        className="stroke-white dark:stroke-zinc-900"
                        strokeWidth="2"
                      />
                      <circle
                        cx={x}
                        cy={y}
                        r="12"
                        fill="var(--brand-color)"
                        fillOpacity="0.15"
                        className="cursor-pointer opacity-0 transition-opacity group-hover/dot:opacity-100"
                      />
                    </g>
                  );
                })}
              </svg>
            </div>
            {/* X Axis Labels */}
            <div className="mt-3 flex justify-between px-1 text-[10px] font-medium text-zinc-400 dark:text-zinc-500">
              {monthlyGrowth.map((d) => (
                <span key={d.month}>{d.month}</span>
              ))}
            </div>
          </div>

          {/* Roles Distribution Panel */}
          <div className="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <h2 className="text-base font-semibold text-zinc-900 dark:text-white">
              Roles Allocation
            </h2>
            <p className="text-xs text-zinc-500 dark:text-zinc-400">
              Total counts split by access levels.
            </p>

            <div className="mt-6 space-y-4">
              {/* Admin row */}
              <div className="space-y-1.5">
                <div className="flex justify-between text-xs">
                  <span className="font-semibold text-zinc-800 dark:text-zinc-200">
                    Administrator
                  </span>
                  <span className="font-bold text-zinc-950 dark:text-white">
                    {stats.roles.admin}
                  </span>
                </div>
                <div className="h-2 w-full rounded-full bg-zinc-100 dark:bg-zinc-800">
                  <div
                    className="h-full rounded-full bg-indigo-500"
                    style={{
                      width: `${stats.totalUsers > 0 ? (stats.roles.admin / stats.totalUsers) * 100 : 0}%`,
                    }}
                  />
                </div>
              </div>

              {/* Editor row */}
              <div className="space-y-1.5">
                <div className="flex justify-between text-xs">
                  <span className="font-semibold text-zinc-800 dark:text-zinc-200">
                    Editor
                  </span>
                  <span className="font-bold text-zinc-950 dark:text-white">
                    {stats.roles.editor}
                  </span>
                </div>
                <div className="h-2 w-full rounded-full bg-zinc-100 dark:bg-zinc-800">
                  <div
                    className="h-full rounded-full bg-emerald-500"
                    style={{
                      width: `${stats.totalUsers > 0 ? (stats.roles.editor / stats.totalUsers) * 100 : 0}%`,
                    }}
                  />
                </div>
              </div>

              {/* User row */}
              <div className="space-y-1.5">
                <div className="flex justify-between text-xs">
                  <span className="font-semibold text-zinc-800 dark:text-zinc-200">
                    Standard User
                  </span>
                  <span className="font-bold text-zinc-950 dark:text-white">
                    {stats.roles.user}
                  </span>
                </div>
                <div className="h-2 w-full rounded-full bg-zinc-100 dark:bg-zinc-800">
                  <div
                    className="h-full rounded-full bg-teal-500"
                    style={{
                      width: `${stats.totalUsers > 0 ? (stats.roles.user / stats.totalUsers) * 100 : 0}%`,
                    }}
                  />
                </div>
              </div>
            </div>

            <div className="mt-8 rounded-lg bg-zinc-50 p-4 dark:bg-zinc-800/30">
              <span className="text-xs font-semibold text-zinc-800 dark:text-zinc-200">
                Tip: Access Controls
              </span>
              <p className="mt-1 text-[11px] leading-relaxed text-zinc-500 dark:text-zinc-400">
                Assign roles wisely. Editors have access to user records. Only
                Administrators can access security configurations.
              </p>
            </div>
          </div>
        </div>

        {/* Recent Registrations list */}
        <div className="rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
          <div className="border-b border-zinc-200 px-6 py-4 dark:border-zinc-800">
            <h2 className="text-base font-semibold text-zinc-900 dark:text-white">
              Recent Registrations
            </h2>
            <p className="text-xs text-zinc-500 dark:text-zinc-400">
              Latest users signed up on the platform.
            </p>
          </div>

          <div className="overflow-x-auto">
            <table className="w-full border-collapse text-left text-sm">
              <thead>
                <tr className="border-b border-zinc-200/80 bg-zinc-50/50 text-xs font-medium text-zinc-500 dark:border-zinc-800/80 dark:bg-zinc-900/50 dark:text-zinc-400">
                  <th className="px-6 py-3">Name</th>
                  <th className="px-6 py-3">Email Address</th>
                  <th className="px-6 py-3">Role</th>
                  <th className="px-6 py-3">Status</th>
                  <th className="px-6 py-3">Signed Up</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-zinc-200 dark:divide-zinc-800">
                {recentUsers.length === 0 ? (
                  <tr>
                    <td
                      colSpan={5}
                      className="px-6 py-8 text-center text-zinc-400"
                    >
                      No users found.
                    </td>
                  </tr>
                ) : (
                  recentUsers.map((user) => (
                    <tr
                      key={user.id}
                      className="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/30"
                    >
                      <td className="px-6 py-4 font-semibold text-zinc-900 dark:text-zinc-200">
                        {user.name}
                      </td>
                      <td className="px-6 py-4 text-zinc-600 dark:text-zinc-400">
                        {user.email}
                      </td>
                      <td className="px-6 py-4">
                        <span
                          className={`inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ${
                            user.role === 'admin'
                              ? 'bg-indigo-500/10 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-400'
                              : user.role === 'editor'
                                ? 'bg-emerald-500/10 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400'
                                : 'bg-zinc-500/10 text-zinc-700 dark:bg-zinc-500/10 dark:text-zinc-400'
                          }`}
                        >
                          {user.role}
                        </span>
                      </td>
                      <td className="px-6 py-4">
                        <span
                          className={`inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium ${
                            user.status === 'active'
                              ? 'bg-emerald-500/15 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400'
                              : user.status === 'suspended'
                                ? 'bg-red-500/15 text-red-700 dark:bg-red-500/15 dark:text-red-400'
                                : 'bg-amber-500/15 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400'
                          }`}
                        >
                          <span
                            className={`mr-1.5 h-1.5 w-1.5 rounded-full ${
                              user.status === 'active'
                                ? 'bg-emerald-500'
                                : user.status === 'suspended'
                                  ? 'bg-red-500'
                                  : 'bg-amber-500'
                            }`}
                          />
                          {user.status}
                        </span>
                      </td>
                      <td className="px-6 py-4 text-zinc-500 dark:text-zinc-500">
                        {new Date(user.created_at).toLocaleDateString(
                          undefined,
                          {
                            year: 'numeric',
                            month: 'short',
                            day: 'numeric',
                          },
                        )}
                      </td>
                    </tr>
                  ))
                )}
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </>
  );
}

// Wrap page in AdminLayout
Index.layout = (page: React.ReactNode) => <AdminLayout>{page}</AdminLayout>;
