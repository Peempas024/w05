<?php
$pageTitle = 'รายงานการบำเพ็ญประโยชน์ | Peemapas';
$currentPage = 'form';

$faculties = [
    'คณะครุศาสตร์',
    'คณะวิทยาศาสตร์และเทคโนโลยี',
    'คณะมนุษยศาสตร์และสังคมศาสตร์',
    'คณะวิทยาการจัดการ',
    'คณะเทคโนโลยีการเกษตร',
    'คณะวิศวกรรมศาสตร์และเทคโนโลยีอุตสาหกรรม',
    'คณะนิติศาสตร์',
    'คณะวิทยาการคอมพิวเตอร์และเทคโนโลยีสารสนเทศ',
    'คณะนิเทศศาสตร์',
    'คณะพยาบาลศาสตร์',
];

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="mx-auto w-full max-w-5xl flex-1 px-4 py-8 sm:px-6" x-data="stua605Form()">

    <div class="no-print mb-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-cyan-400/20 bg-black p-4 backdrop-blur">
        <div>
            <h1 class="text-base font-semibold text-white">แบบฟอร์มรายงานการบำเพ็ญประโยชน์</h1>
            <p class="text-xs text-slate-400">กรอกข้อมูลให้ครบถ้วน ระบบจะตรวจสอบความถูกต้องและคำนวณชั่วโมงให้อัตโนมัติ</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" @click="checkValidation()"
                class="inline-flex items-center gap-1.5 rounded-xl border border-cyan-400/40 bg-cyan-400/10 px-3.5 py-2 text-xs font-semibold text-cyan-300 transition hover:bg-cyan-400/20">
                ✓ ตรวจสอบฟอร์ม
            </button>

            <button type="button" @click="printForm()"
                class="inline-flex items-center gap-1.5 rounded-xl border border-white/15 bg-white/5 px-3.5 py-2 text-xs font-semibold text-slate-200 transition hover:bg-white/10">
                พิมพ์ / PDF
            </button>

            <button type="button" @click="confirmReset = true"
                class="inline-flex items-center gap-1.5 rounded-xl border border-rose-500/30 bg-rose-500/10 px-3 py-2 text-xs font-medium text-rose-300 transition hover:bg-rose-500/20">
                ล้างฟอร์ม
            </button>
        </div>
    </div>

    <div x-cloak x-show="submitStatus === 'success'" x-transition
         class="no-print mb-6 rounded-2xl border border-emerald-500/40 bg-emerald-950/50 p-4 text-sm text-emerald-200">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3">
                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-500/20 text-emerald-400">✓</span>
                <div>
                    <p class="font-bold text-emerald-300">ส่งข้อมูลแบบฟอร์มรายงานการบำเพ็ญประโยชน์สำเร็จ!</p>
                    <p class="mt-1 text-xs text-emerald-200/90">
                        รหัสอ้างอิง: <span class="font-mono font-semibold text-white" x-text="refCode"></span> | 
                        ผู้ยื่น: <span class="font-semibold text-white" x-text="form.prefix + form.fullName"></span> 
                        (<span x-text="form.studentId"></span>) — รวมจำนวน <span class="font-bold text-white" x-text="form.totalHours"></span> ชั่วโมง
                    </p>
                </div>
            </div>
            <button type="button" @click="submitStatus = null" class="text-xs text-emerald-300 underline hover:text-white">ปิด</button>
        </div>
    </div>

    <div x-cloak x-show="submitStatus === 'error' && Object.keys(errors).length > 0" x-transition
         class="no-print mb-6 rounded-2xl border border-rose-500/40 bg-rose-950/40 p-4 text-sm text-rose-200">
        <div class="flex items-center justify-between font-semibold text-rose-300">
            <span>✕ ส่งข้อมูลไม่สำเร็จ — กรุณาแก้ไขข้อมูลที่ไม่ถูกต้อง (<span x-text="Object.keys(errors).length"></span> รายการ)</span>
            <button type="button" @click="submitStatus = null" class="text-xs underline hover:text-white">ปิดแจ้งเตือน</button>
        </div>
        <ul class="mt-2 list-inside list-disc space-y-1 text-xs text-rose-200/90">
            <template x-for="(msg, key) in errors" :key="key">
                <li x-text="msg"></li>
            </template>
        </ul>
    </div>

    <form @submit.prevent="submitForm()" novalidate>
        <div id="a4-sheet" class="font-sarabun mx-auto max-w-[210mm] rounded-2xl border border-cyan-400/20 bg-black p-6 text-[15px] leading-relaxed text-slate-100 shadow-2xl sm:p-10">

            <div class="flex justify-end">
                <span class="border border-cyan-400/20 px-3 py-0.5 text-xs font-bold tracking-wider">StuA_๖๐๕</span>
            </div>

            <div class="mt-1 flex flex-col items-center text-center">
                <img src="https://upload.wikimedia.org/wikipedia/commons/1/14/Rambhai_Barni_Rajabhat_University_Emblem.png?utm_source=th.wikipedia.org&utm_campaign=index&utm_content=original" alt="Logo" class="flex h-32 w-28 items-center justify-center rounded-full border-2 border-cyan-400 text-[11px] font-bold tracking-widest">
</img >
                <h2 class="mt-2 text-xl font-bold tracking-wide">รายงานการบำเพ็ญประโยชน์</h2>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-end gap-1.5 text-sm">
                <span>วันที่</span>
                <input type="text" x-model="form.docDay" @input="validateField('docDate')" maxlength="2" placeholder="วว"
                       :class="errors.docDate ? 'gov-dotted-error' : ''" class="gov-dotted w-12 text-center">
                <span>เดือน</span>
                <input type="text" x-model="form.docMonth" @input="validateField('docDate')" placeholder="เดือน"
                       :class="errors.docDate ? 'gov-dotted-error' : ''" class="gov-dotted w-28 text-center">
                <span>พ.ศ.</span>
                <input type="text" x-model="form.docYear" @input="validateField('docDate')" maxlength="4" placeholder="๒๕๖๙"
                       :class="errors.docDate ? 'gov-dotted-error' : ''" class="gov-dotted w-16 text-center">
            </div>

            <div class="mt-4 space-y-2">
                <div class="flex gap-2">
                    <span class="font-bold whitespace-nowrap">เรื่อง</span>
                    <span>ขออนุญาตรายงานผลการบำเพ็ญประโยชน์และขอความอนุเคราะห์บันทึกชั่วโมงกิจกรรม</span>
                </div>
                <div class="flex gap-2">
                    <span class="font-bold whitespace-nowrap">เรียน</span>
                    <span>ผู้อำนวยการกองพัฒนานักศึกษา</span>
                </div>
                <div class="flex flex-wrap items-start gap-3">
                    <span class="font-bold whitespace-nowrap">สิ่งที่ส่งมาด้วย</span>
                    <div class="flex flex-wrap items-center gap-4">
                        <label class="inline-flex cursor-pointer items-center gap-1.5">
                            <input type="checkbox" x-model="form.attachPhoto" class="h-4 w-4 accent-cyan-400">
                            <span>๑. ภาพถ่ายกิจกรรม</span>
                        </label>
                        <label class="inline-flex cursor-pointer items-center gap-1.5">
                            <input type="checkbox" x-model="form.attachOther" class="h-4 w-4 accent-cyan-400">
                            <span>๒. หลักฐานอื่นๆ</span>
                        </label>
                        <input type="text" x-show="form.attachOther" x-model="form.attachOtherText" placeholder="ระบุหลักฐาน..."
                               class="gov-dotted w-48 text-sm">
                    </div>
                </div>
            </div>

            <div class="mt-5 space-y-2.5 indent-10">
                <div class="flex flex-wrap items-baseline gap-y-2">
                    <span class="indent-0">ด้วย ข้าพเจ้า</span>
                    <select x-model="form.prefix" class="gov-dotted mx-1 indent-0 text-sm">
                        <option class="text-black" value="นาย">นาย</option>
                        <option class="text-black" value="นางสาว">นางสาว</option>
                        <option class="text-black" value="นาง">นาง</option>
                    </select>
                    <input type="text" x-model="form.fullName" @input="validateField('fullName')" placeholder="ชื่อ - นามสกุล"
                           :class="errors.fullName ? 'gov-dotted-error' : ''" class="gov-dotted min-w-[210px] flex-1 indent-0">
                    
                    <span class="ml-2 indent-0">รหัสนักศึกษา</span>
                    <input type="text" inputmode="numeric" x-model="form.studentId"
                           @input="form.studentId = form.studentId.replace(/\D/g, '').slice(0, 10); validateField('studentId')"
                           maxlength="10" placeholder="ตัวเลข 10 หลัก"
                           :class="errors.studentId ? 'gov-dotted-error' : ''" class="gov-dotted ml-1 w-36 indent-0 text-center">
                </div>

                <div class="flex flex-wrap items-baseline gap-y-2 indent-0">
                    <span>คณะ</span>
                    <select x-model="form.faculty" @change="validateField('faculty')"
                            :class="errors.faculty ? 'gov-dotted-error' : ''" class="gov-dotted mx-1.5 min-w-[240px] flex-1 text-sm indent-0">
                        <option value="">-- เลือกคณะ --</option>
                        <?php foreach ($faculties as $fac): ?>
                            <option class="text-black" value="<?= htmlspecialchars($fac) ?>"><?= htmlspecialchars($fac) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <span class="ml-2">สาขาวิชา</span>
                    <input type="text" x-model="form.major" @input="validateField('major')" placeholder="ระบุสาขาวิชา"
                           :class="errors.major ? 'gov-dotted-error' : ''" class="gov-dotted ml-1.5 min-w-[180px] flex-1">
                </div>

                <div class="flex flex-wrap items-baseline gap-y-2 indent-0">
                    <span>โทรศัพท์มือถือ</span>
                    <input type="tel" inputmode="numeric" x-model="form.phone"
                           @input="form.phone = form.phone.replace(/\D/g, '').slice(0, 10); validateField('phone')"
                           maxlength="10" placeholder="08XXXXXXXX"
                           :class="errors.phone ? 'gov-dotted-error' : ''" class="gov-dotted mx-1.5 w-36 text-center">

                    <span>ได้บำเพ็ญประโยชน์ ณ (สถานที่)</span>
                    <input type="text" x-model="form.location" @input="validateField('location')" placeholder="ระบุสถานที่ทำกิจกรรม"
                           :class="errors.location ? 'gov-dotted-error' : ''" class="gov-dotted ml-1.5 min-w-[200px] flex-1">
                </div>

                <div class="flex flex-wrap items-baseline gap-y-2 indent-0">
                    <span>ในวันที่</span>
                    <input type="date" x-model="form.activityDate" class="gov-dotted mx-1 text-sm [color-scheme:dark]" @input="validateField('activityDate')" placeholder="เช่น ๑๙ พฤศจิกายน ๒๕๖๙"
                           :class="errors.activityDate ? 'gov-dotted-error' : ''" class="gov-dotted mx-1.5 w-44 text-center">

                    <span>ตั้งแต่เวลา</span>
                    <input type="time" x-model="form.startTime" @change="calcHours()"
                           :class="errors.time ? 'gov-dotted-error' : ''" class="gov-dotted mx-1 text-sm [color-scheme:dark]">
                    <span>น. ถึง</span>
                    <input type="time" x-model="form.endTime" @change="calcHours()"
                           :class="errors.time ? 'gov-dotted-error' : ''" class="gov-dotted mx-1 text-sm [color-scheme:dark]">
                    <span>น.</span>

                    <span class="ml-2">รวมเป็น</span>
                    <input type="number" step="0.5" x-model="form.totalHours" @input="validateField('totalHours')" placeholder="0"
                           :class="errors.totalHours ? 'gov-dotted-error' : ''" class="gov-dotted mx-1 w-16 text-center font-bold text-cyan-300">
                    <span>ชม.</span>
                </div>

                <div class="indent-0">
                    <span>ซึ่งมีลักษณะกิจกรรม/งานที่ได้รับมอบหมายให้ปฏิบัติ</span>
                    <textarea rows="2" x-model="form.description" @input="validateField('description')" placeholder="อธิบายรายละเอียดลักษณะงานที่ปฏิบัติ..."
                              :class="errors.description ? 'gov-dotted-error' : ''"
                              class="gov-dotted mt-1 w-full resize-none leading-7"></textarea>
                </div>
            </div>

            <div class="mt-4">
                <p class="indent-10">ทั้งนี้ ข้าพเจ้าได้แนบหลักฐานเป็นภาพถ่าย ดังภาพ</p>
                <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="flex flex-col items-center">
                        <div class="relative flex h-44 w-full items-center justify-center overflow-hidden rounded-lg border border-dashed bg-slate-950/40"
                             :class="errors.photos ? 'border-rose-500' : 'border-slate-500'">
                            <template x-if="photo1">
                                <div class="relative h-full w-full">
                                    <img :src="photo1" alt="ภาพที่ ๑" class="h-full w-full object-contain">
                                    <button type="button" @click="photo1 = null; validateField('photos')" class="no-print absolute top-2 right-2 rounded-lg bg-rose-600 px-2 py-1 text-xs text-white hover:bg-rose-500">ลบ</button>
                                </div>
                            </template>
                            <template x-if="!photo1">
                                <label class="no-print flex h-full w-full cursor-pointer flex-col items-center justify-center p-4 text-center text-xs text-slate-400 hover:text-cyan-300">
                                    <span>+ คลิกเพื่อแนบภาพที่ ๑</span>
                                    <span class="mt-1 text-[11px] text-slate-500">(JPG, PNG, WEBP)</span>
                                    <input type="file" accept="image/*" @change="handlePhoto($event, 1)" class="hidden">
                                </label>
                            </template>
                        </div>
                        <span class="mt-1.5 text-sm font-semibold">ภาพที่ ๑</span>
                    </div>

                    <!-- ภาพที่ ๒ -->
                    <div class="flex flex-col items-center">
                        <div class="relative flex h-44 w-full items-center justify-center overflow-hidden rounded-lg border border-dashed bg-slate-950/40"
                             :class="errors.photos ? 'border-rose-500' : 'border-slate-500'">
                            <template x-if="photo2">
                                <div class="relative h-full w-full">
                                    <img :src="photo2" alt="ภาพที่ ๒" class="h-full w-full object-contain">
                                    <button type="button" @click="photo2 = null; validateField('photos')" class="no-print absolute top-2 right-2 rounded-lg bg-rose-600 px-2 py-1 text-xs text-white hover:bg-rose-500">ลบ</button>
                                </div>
                            </template>
                            <template x-if="!photo2">
                                <label class="no-print flex h-full w-full cursor-pointer flex-col items-center justify-center p-4 text-center text-xs text-slate-400 hover:text-cyan-300">
                                    <span>+ คลิกเพื่อแนบภาพที่ ๒</span>
                                    <span class="mt-1 text-[11px] text-slate-500">(JPG, PNG, WEBP)</span>
                                    <input type="file" accept="image/*" @change="handlePhoto($event, 2)" class="hidden">
                                </label>
                            </template>
                        </div>
                        <span class="mt-1.5 text-sm font-semibold">ภาพที่ ๒</span>
                    </div>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2">
                <!-- ซ้าย: นักศึกษา -->
                <div class="flex flex-col items-center justify-end text-center text-sm">
                    <div class="h-10"></div>
                    <div>(ลงชื่อ) <input type="text" x-model="form.studentSign" class="gov-dotted w-44 text-center"> นักศึกษา</div>
                    <div class="mt-1">
                        ( <span class="inline-block min-w-[170px] border-b border-dotted border-slate-400 px-2" x-text="form.fullName ? (form.prefix + form.fullName) : ''"></span> )
                    </div>
                </div>

                <div class="flex flex-col items-center text-center text-sm">
                    <p class="mb-3 text-xs">ข้าพเจ้าขอรับรองว่า การบำเพ็ญประโยชน์ของนักศึกษา ได้ดำเนินกิจกรรม ดังกล่าวจริง</p>
                    <div>(ลงชื่อ) <input type="text" x-model="form.certifierSign" class="gov-dotted w-40 text-center"> ผู้ควบคุม/ผู้รับรอง</div>
                    <div class="mt-1">( <input type="text" x-model="form.certifierName" placeholder="ชื่อ-สกุล ผู้รับรอง" class="gov-dotted w-44 text-center"> )</div>
                    <div class="mt-1">ตำแหน่ง <input type="text" x-model="form.certifierRole" placeholder="ระบุตำแหน่ง" class="gov-dotted w-44 text-center"></div>
                </div>
            </div>

        </div>

        <div class="no-print mx-auto mt-6 flex max-w-[210mm] flex-col items-center justify-between gap-4 rounded-2xl border border-cyan-400/20 bg-black p-5 sm:flex-row">
            <p class="text-xs text-slate-400">
                กรุณาตรวจสอบความถูกต้องของข้อมูลและรูปภาพหลักฐานก่อนกดส่งแบบฟอร์ม
            </p>
            <div class="flex w-full items-center justify-end gap-3 sm:w-auto">
                <button type="button" @click="printForm()"
                        class="rounded-xl border border-white/15 bg-white/5 px-4 py-2.5 text-sm font-medium text-slate-200 transition hover:bg-white/10">
                    พิมพ์เอกสาร
                </button>
                <button type="submit" :disabled="isSubmitting"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-cyan-400 px-6 py-2.5 text-sm font-bold text-slate-950 shadow-lg shadow-cyan-400/20 transition hover:bg-cyan-300 disabled:opacity-50">
                    <span x-show="!isSubmitting">ส่งแบบฟอร์มรายงาน (Submit)</span>
                    <span x-show="isSubmitting">กำลังตรวจสอบและบันทึก...</span>
                </button>
            </div>
        </div>
    </form>

    <div x-cloak x-show="showResultModal" class="no-print fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm">
        <div class="w-full max-w-md rounded-2xl border border-white/15 bg-slate-900 p-6 shadow-2xl">
            <template x-if="submitStatus === 'success'">
                <div class="text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-500/20 text-2xl text-emerald-400">✓</div>
                    <h3 class="mt-4 text-lg font-bold text-white">บันทึกและส่งรายงานสำเร็จ!</h3>
                    <p class="mt-1 text-xs text-slate-400">รหัสอ้างอิงเอกสาร: <span class="font-mono font-semibold text-cyan-300" x-text="refCode"></span></p>
                    
                    <div class="mt-4 space-y-1.5 rounded-xl border border-white/10 bg-slate-950/60 p-3.5 text-left text-xs text-slate-300">
                        <div><span class="text-slate-500">ชื่อ-สกุล:</span> <span x-text="form.prefix + form.fullName"></span></div>
                        <div><span class="text-slate-500">รหัสนักศึกษา:</span> <span x-text="form.studentId"></span></div>
                        <div><span class="text-slate-500">คณะ:</span> <span x-text="form.faculty"></span></div>
                        <div><span class="text-slate-500">สถานที่:</span> <span x-text="form.location"></span></div>
                        <div><span class="text-slate-500">จำนวนชั่วโมง:</span> <span class="font-bold text-emerald-400" x-text="form.totalHours + ' ชั่วโมง'"></span></div>
                    </div>

                    <div class="mt-5 flex justify-center gap-2">
                        <button type="button" @click="showResultModal = false; window.print()" class="rounded-xl border border-cyan-400/40 bg-cyan-400/10 px-4 py-2 text-xs font-semibold text-cyan-300 hover:bg-cyan-400/20">พิมพ์ใบรายงาน</button>
                        <button type="button" @click="showResultModal = false" class="rounded-xl bg-emerald-500 px-5 py-2 text-xs font-bold text-slate-950 hover:bg-emerald-400">ตกลง</button>
                    </div>
                </div>
            </template>

            <template x-if="submitStatus === 'error'">
                <div class="text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-rose-500/20 text-2xl text-rose-400">✕</div>
                    <h3 class="mt-4 text-lg font-bold text-white">ส่งข้อมูลไม่สำเร็จ</h3>
                    <p class="mt-1 text-xs text-slate-300">พบข้อมูลที่ไม่ถูกต้องหรือกรอกไม่ครบจำนวน <span class="font-bold text-rose-400" x-text="Object.keys(errors).length"></span> รายการ</p>
                    <p class="mt-2 text-xs text-slate-400">กรุณาตรวจสอบช่องที่มีเส้นขอบสีแดงและแก้ไขให้ถูกต้อง</p>
                    <div class="mt-5">
                        <button type="button" @click="showResultModal = false" class="w-full rounded-xl bg-rose-500 px-4 py-2.5 text-xs font-bold text-white hover:bg-rose-400">กลับไปแก้ไขข้อมูล</button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <div x-cloak x-show="confirmReset" class="no-print fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm">
        <div class="w-full max-w-sm rounded-2xl border border-white/10 bg-slate-900 p-6 shadow-2xl">
            <h3 class="text-lg font-bold text-white">ยืนยันการล้างข้อมูล?</h3>
            <p class="mt-2 text-sm text-slate-400">ข้อมูลที่กรอกและรูปภาพที่แนบไว้ทั้งหมดในฟอร์มนี้จะถูกลบออก</p>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" @click="confirmReset = false" class="rounded-xl border border-white/10 px-4 py-2 text-xs font-medium text-slate-300 hover:bg-white/5">ยกเลิก</button>
                <button type="button" @click="resetForm()" class="rounded-xl bg-rose-500 px-4 py-2 text-xs font-bold text-white hover:bg-rose-400">ล้างข้อมูลทั้งหมด</button>
            </div>
        </div>
    </div>
</main>

<script>
function stua605Form() {
    return {
        confirmReset: false,
        isSubmitting: false,
        submitStatus: null, // 'success' | 'error' | null
        showResultModal: false,
        refCode: '',
        photo1: null,
        photo2: null,
        errors: {},
        form: {
            docDay: '', docMonth: '', docYear: '2569',
            attachPhoto: true, attachOther: false, attachOtherText: '',
            prefix: 'นาย', fullName: '', studentId: '',
            faculty: '', major: '', phone: '',
            location: '', activityDate: '',
            startTime: '', endTime: '', totalHours: '',
            description: '',
            studentSign: '', certifierSign: '', certifierName: '', certifierRole: ''
        },
        calcHours() {
            if (!this.form.startTime || !this.form.endTime) return;
            const [sh, sm] = this.form.startTime.split(':').map(Number);
            const [eh, em] = this.form.endTime.split(':').map(Number);
            const diff = ((eh * 60 + em) - (sh * 60 + sm)) / 60;
            if (diff <= 0) {
                this.errors.time = 'เวลาสิ้นสุดต้องมากกว่าเวลาเริ่มต้น';
                this.form.totalHours = '';
            } else {
                delete this.errors.time;
                this.form.totalHours = Number.isInteger(diff) ? diff : diff.toFixed(1);
                delete this.errors.totalHours;
            }
        },
        validateField(field) {
            const f = this.form;
            if (field === 'docDate') {
                (!f.docDay.trim() || !f.docMonth.trim() || !f.docYear.trim())
                    ? this.errors.docDate = 'กรุณากรอกวันที่ เดือน และ พ.ศ. ให้ครบถ้วน'
                    : delete this.errors.docDate;
            }
            if (field === 'fullName') {
                !f.fullName.trim() ? this.errors.fullName = 'กรุณากรอกชื่อ-นามสกุลนักศึกษา' : delete this.errors.fullName;
            }
            if (field === 'studentId') {
                !/^\d{10}$/.test(f.studentId.trim()) ? this.errors.studentId = 'รหัสนักศึกษาต้องเป็นตัวเลข 10 หลักเท่านั้น' : delete this.errors.studentId;
            }
            if (field === 'faculty') {
                !f.faculty ? this.errors.faculty = 'กรุณาเลือกคณะ' : delete this.errors.faculty;
            }
            if (field === 'major') {
                !f.major.trim() ? this.errors.major = 'กรุณากรอกสาขาวิชา' : delete this.errors.major;
            }
            if (field === 'phone') {
                !/^0\d{9}$/.test(f.phone.trim()) ? this.errors.phone = 'เบอร์โทรศัพท์มือถือต้องเป็นตัวเลข 10 หลัก ขึ้นต้นด้วย 0' : delete this.errors.phone;
            }
            if (field === 'location') {
                !f.location.trim() ? this.errors.location = 'กรุณาระบุสถานที่บำเพ็ญประโยชน์' : delete this.errors.location;
            }
            if (field === 'activityDate') {
                !f.activityDate.trim() ? this.errors.activityDate = 'กรุณาระบุวันที่ปฏิบัติกิจกรรม' : delete this.errors.activityDate;
            }
            if (field === 'totalHours') {
                (!f.totalHours || Number(f.totalHours) <= 0) ? this.errors.totalHours = 'จำนวนชั่วโมงต้องมากกว่า 0' : delete this.errors.totalHours;
            }
            if (field === 'description') {
                !f.description.trim() ? this.errors.description = 'กรุณาระบุลักษณะกิจกรรม/งานที่ปฏิบัติ' : delete this.errors.description;
            }
            if (field === 'photos') {
                (this.form.attachPhoto && (!this.photo1 || !this.photo2))
                    ? this.errors.photos = 'กรุณาแนบภาพถ่ายกิจกรรมให้ครบทั้ง ๒ ภาพ'
                    : delete this.errors.photos;
            }
        },
        validateAll() {
            ['docDate', 'fullName', 'studentId', 'faculty', 'major', 'phone', 'location', 'activityDate', 'totalHours', 'description', 'photos']
                .forEach(k => this.validateField(k));
            if (!this.form.startTime || !this.form.endTime) {
                this.errors.time = 'กรุณาระบุเวลาเริ่มต้นและเวลาสิ้นสุด';
            }
            return Object.keys(this.errors).length === 0;
        },
        checkValidation() {
            const isValid = this.validateAll();
            this.submitStatus = isValid ? null : 'error';
            if (!isValid) window.scrollTo({ top: 0, behavior: 'smooth' });
        },
        submitForm() {
            this.isSubmitting = true;
            setTimeout(() => {
                this.isSubmitting = false;
                if (this.validateAll()) {
                    this.refCode = 'STUA605-' + Math.floor(100000 + Math.random() * 900000);
                    this.submitStatus = 'success';
                } else {
                    this.submitStatus = 'error';
                }
                this.showResultModal = true;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }, 300);
        },
        printForm() {
            if (this.validateAll()) {
                window.print();
            } else {
                this.submitStatus = 'error';
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },
        handlePhoto(e, slot) {
            const file = e.target.files[0];
            if (!file || !file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                if (slot === 1) this.photo1 = ev.target.result;
                if (slot === 2) this.photo2 = ev.target.result;
                this.validateField('photos');
            };
            reader.readAsDataURL(file);
        },
        resetForm() {
            this.errors = {};
            this.submitStatus = null;
            this.photo1 = null;
            this.photo2 = null;
            this.form = {
                docDay: '', docMonth: '', docYear: '2569',
                attachPhoto: true, attachOther: false, attachOtherText: '',
                prefix: 'นาย', fullName: '', studentId: '',
                faculty: '', major: '', phone: '',
                location: '', activityDate: '',
                startTime: '', endTime: '', totalHours: '',
                description: '',
                studentSign: '', certifierSign: '', certifierName: '', certifierRole: ''
            };
            this.confirmReset = false;
        }
    }
}
</script>

<?php include 'includes/footer.php'; ?>