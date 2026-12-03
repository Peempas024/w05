<?php
$pageTitle = 'รายวิชาและผลการเรียนที่คาดหวัง | Peemapas';
$currentPage = 'courses';

$gradePoints = [
    'A'  => 4.00,
    'B+' => 3.50,
    'B'  => 3.00,
    'C+' => 2.50,
    'C'  => 2.00,
    'D+' => 1.50,
    'D'  => 1.00,
    'F'  => 0.00,
];

$submittedCourses = [];
$totalCredits = 0;
$totalPoints = 0;
$gpa = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['courses'])) {
    foreach ($_POST['courses'] as $item) {
        $code    = trim($item['code'] ?? '');
        $name    = trim($item['name'] ?? '');
        $credits = (int)($item['credits'] ?? 0);
        $grade   = $item['grade'] ?? '';

        if ($code !== '' && $name !== '' && $credits > 0 && isset($gradePoints[$grade])) {
            $point = $credits * $gradePoints[$grade];
            $totalCredits += $credits;
            $totalPoints += $point;
            $submittedCourses[] = [
                'code'    => $code,
                'name'    => $name,
                'credits' => $credits,
                'grade'   => $grade,
                'point'   => $point,
            ];
        }
    }
    if ($totalCredits > 0) {
        $gpa = number_format($totalPoints / $totalCredits, 2);
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main class="mx-auto flex w-full max-w-6xl flex-1 items-center px-5 py-12 sm:px-6 sm:py-16" x-data="{ rows: [1, 2, 3], nextId: 4 }">
    <section class="mx-auto w-full max-w-4xl space-y-8">
        <div class="relative overflow-hidden rounded-3xl border border-cyan-400/20 bg-black p-6 shadow-2xl shadow-cyan-950/20 sm:p-10">
            <div class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-20 h-64 w-64 rounded-full bg-blue-500/10 blur-3xl"></div>

            <div class="relative">
                <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-cyan-400/20 bg-cyan-400/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-cyan-300">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-cyan-300"></span>Expected Grades
                </span>
                <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-4xl">
                    รายวิชาและ<span class="text-cyan-300">ผลการเรียนที่คาดหวัง</span>
                </h1>
                <p class="mt-2 text-sm leading-7 text-slate-300 sm:text-base">
                    กรอกรหัสวิชา ชื่อรายวิชา หน่วยกิต และเลือกเกรดที่คาดหวัง แล้วกดส่งข้อมูลเพื่อคำนวณผลลัพธ์
                </p>

                <form method="POST" action="" class="mt-8 space-y-6">
                    <div class="overflow-x-auto rounded-2xl border border-white/10 bg-slate-950/60">
                        <table class="w-full border-collapse text-left text-sm">
                            <thead>
                                <tr class="border-b border-white/10 bg-white/5 text-xs font-semibold uppercase tracking-wider text-cyan-300">
                                    <th class="px-4 py-3.5">รหัสวิชา</th>
                                    <th class="px-4 py-3.5">ชื่อรายวิชา</th>
                                    <th class="w-24 px-3 py-3.5 text-center">หน่วยกิต</th>
                                    <th class="w-36 px-3 py-3.5 text-center">เกรดที่คาดหวัง</th>
                                    <th class="w-12 px-2 py-3.5 text-center"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10">
                                <template x-for="(row, index) in rows" :key="row">
                                    <tr class="transition hover:bg-white/[0.02]">
                                        <td class="p-2.5">
                                            <input type="text" :name="`courses[${index}][code]`" placeholder="เช่น 4123401" required
                                                   class="w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm text-white placeholder-slate-500 outline-none transition focus:border-cyan-400 focus:bg-cyan-400/5">
                                        </td>
                                        <td class="p-2.5">
                                            <input type="text" :name="`courses[${index}][name]`" placeholder="ชื่อรายวิชา" required
                                                   class="w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm text-white placeholder-slate-500 outline-none transition focus:border-cyan-400 focus:bg-cyan-400/5">
                                        </td>
                                        <td class="p-2.5">
                                            <input type="number" :name="`courses[${index}][credits]`" min="1" max="6" value="3" required
                                                   class="w-full rounded-xl border border-white/10 bg-white/5 px-2 py-2 text-center text-sm text-white outline-none transition focus:border-cyan-400 focus:bg-cyan-400/5">
                                        </td>
                                        <td class="p-2.5">
                                            <select :name="`courses[${index}][grade]`"
                                                    class="w-full rounded-xl border border-white/10 bg-slate-900 px-2 py-2 text-center text-sm text-cyan-300 outline-none transition focus:border-cyan-400">
                                                <?php foreach ($gradePoints as $g => $val): ?>
                                                    <option value="<?= $g ?>"><?= $g ?> (<?= number_format($val, 2) ?>)</option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td class="p-2.5 text-center">
                                            <button type="button" x-show="rows.length > 1" @click="rows = rows.filter(r => r !== row)"
                                                    class="rounded-lg p-1.5 text-slate-500 transition hover:bg-rose-500/10 hover:text-rose-400" title="ลบรายวิชา">
                                                ✕
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                        <button type="button" @click="rows.push(nextId++)"
                                class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-white/10">
                            <span>+</span> เพิ่มรายวิชา
                        </button>
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-cyan-400 px-6 py-2.5 text-sm font-bold text-slate-950 shadow-lg shadow-cyan-950/30 transition hover:-translate-y-0.5 hover:bg-cyan-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-300">
                            ส่งข้อมูลและคำนวณเกรด <span aria-hidden="true">→</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <?php if (!empty($submittedCourses)): ?>
            <div class="relative overflow-hidden rounded-3xl border border-cyan-400/30 bg-black p-6 shadow-2xl shadow-cyan-950/20 sm:p-10">
                <div class="pointer-events-none absolute -right-16 -bottom-16 h-56 w-56 rounded-full bg-cyan-400/10 blur-3xl"></div>
                <div class="relative">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-xl font-bold text-white">สรุปผลการเรียนที่คาดหวัง</h2>
                            <p class="text-xs text-slate-400">คำนวณจากรายวิชาทั้งหมด <?= count($submittedCourses) ?> รายวิชา</p>
                        </div>
                        <span class="rounded-full border border-cyan-400/30 bg-cyan-400/10 px-4 py-2 text-sm font-bold text-cyan-300">
                            GPA คาดหวัง: <?= $gpa ?> <span class="font-normal text-slate-300">(รวม <?= $totalCredits ?> หน่วยกิต)</span>
                        </span>
                    </div>

                    <div class="mt-6 overflow-x-auto rounded-2xl border border-white/10 bg-slate-950/60">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-white/10 bg-white/5 text-xs font-semibold uppercase tracking-wider text-slate-300">
                                    <th class="px-4 py-3">รหัสวิชา</th>
                                    <th class="px-4 py-3">ชื่อรายวิชา</th>
                                    <th class="px-4 py-3 text-center">หน่วยกิต</th>
                                    <th class="px-4 py-3 text-center">เกรดที่คาดหวัง</th>
                                    <th class="px-4 py-3 text-right">แต้มระดับคะแนน</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10 text-slate-200">
                                <?php foreach ($submittedCourses as $c): ?>
                                    <tr class="transition hover:bg-white/[0.02]">
                                        <td class="px-4 py-3 font-mono text-xs text-slate-400"><?= htmlspecialchars($c['code'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="px-4 py-3 font-medium text-white"><?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="px-4 py-3 text-center"><?= $c['credits'] ?></td>
                                        <td class="px-4 py-3 text-center font-bold text-cyan-300"><?= htmlspecialchars($c['grade'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="px-4 py-3 text-right font-mono"><?= number_format($c['point'], 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>