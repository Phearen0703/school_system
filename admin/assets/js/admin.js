// Admin Dashboard JS logic

document.addEventListener('DOMContentLoaded', () => {

    // 1. Sidebar Navigation Logic
    const navItems = document.querySelectorAll('.nav-item[data-page]');
    const pages = document.querySelectorAll('.page-content');

    navItems.forEach(item => {
        item.addEventListener('click', (e) => {
            // Prevent default if it's not a real link
            if (item.getAttribute('href') === '#') {
                e.preventDefault();
                
                // Remove active class from all
                navItems.forEach(nav => nav.classList.remove('active'));
                pages.forEach(page => page.style.display = 'none');

                // Add active to clicked
                item.classList.add('active');
                
                // Show selected page
                const targetPage = item.getAttribute('data-page');
                const pageEl = document.getElementById(`page-${targetPage}`);
                if (pageEl) {
                    pageEl.style.display = 'block';
                }
            }
        });
    });

    // 2. Mock Data generation for Tables
    const mockApplications = [
        { name: 'សុវណ្ណារ៉ា មាស', program: 'អនុបណ្ឌិត វិទ្យាសាស្ត្រកុំព្យូទ័រ', date: '២៤ តុលា ២០២៦', status: 'កំពុងរង់ចាំ' },
        { name: 'ចាន់ថា សុខ', program: 'បរិញ្ញាបត្រ វិស្វកម្ម', date: '២៣ តុលា ២០២៦', status: 'យល់ព្រម' },
        { name: 'រតនា ឈិន', program: 'អនុបណ្ឌិត គ្រប់គ្រងពាណិជ្ជកម្ម', date: '២២ តុលា ២០២៦', status: 'យល់ព្រម' },
        { name: 'វីរៈ ដេត', program: 'បរិញ្ញាបត្រ រចនាក្រាហ្វិក', date: '២១ តុលា ២០២៦', status: 'កំពុងរង់ចាំ' }
    ];

    const tbody = document.getElementById('applications-table');
    
    if (tbody) {
        mockApplications.forEach(app => {
            const tr = document.createElement('tr');
            
            const statusClass = app.status === 'យល់ព្រម' ? 'status-active' : 'status-pending';

            tr.innerHTML = `
                <td><strong>${app.name}</strong></td>
                <td>${app.program}</td>
                <td>${app.date}</td>
                <td><span class="status-badge ${statusClass}">${app.status}</span></td>
                <td>
                    <button class="action-btn" title="View"><i class="fa-solid fa-eye"></i></button>
                    <button class="action-btn" title="Edit"><i class="fa-solid fa-pen"></i></button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    }

    // Mock data for Students Directory
    const mockStudents = [
        { id: 'STU-10042', name: 'សិរីវឌ្ឍន៍ សុខ', major: 'បច្ចេកវិទ្យាព័ត៌មាន', year: 'ឆ្នាំទី ៣', gpa: '3.8' },
        { id: 'STU-10043', name: 'កល្យាណ ជា', major: 'ជីវវិទ្យា', year: 'ឆ្នាំទី ៤', gpa: '3.9' },
        { id: 'STU-10044', name: 'ឧត្តម សំ', major: 'សេដ្ឋកិច្ច', year: 'ឆ្នាំទី ២', gpa: '3.4' },
        { id: 'STU-10045', name: 'សុភា លី', major: 'វិទ្យាសាស្ត្រកុំព្យូទ័រ', year: 'ឆ្នាំទី ១', gpa: '4.0' },
        { id: 'STU-10046', name: 'វុទ្ធី ម៉ៅ', major: 'គណិតវិទ្យា', year: 'ឆ្នាំទី ៣', gpa: '3.6' },
    ];

    const studentBody = document.getElementById('students-table');
    if (studentBody) {
        mockStudents.forEach(stu => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><span style="font-family: monospace; color: #6b7280;">${stu.id}</span></td>
                <td><strong>${stu.name}</strong></td>
                <td>${stu.major}</td>
                <td>${stu.year}</td>
                <td><strong>${stu.gpa}</strong></td>
                <td>
                    <button class="action-btn" title="Edit"><i class="fa-solid fa-pen"></i></button>
                    <button class="action-btn" title="Delete" style="color: #ef4444;"><i class="fa-solid fa-trash"></i></button>
                </td>
            `;
            studentBody.appendChild(tr);
        });
    }

    // 3. Mock data for CMS Featured Programs
    const mockPrograms = [
        { tag: 'បច្ចេកវិទ្យា', title: 'បរិញ្ញាបត្រ វិទ្យាសាស្ត្រកុំព្យូទ័រ', desc: 'សិក្សាស៊ីជម្រៅលើវិស្វកម្មសូហ្វវែរ និង AI...', img: 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=100' },
        { tag: 'ពាណិជ្ជកម្ម', title: 'អនុបណ្ឌិត គ្រប់គ្រងពាណិជ្ជកម្ម', desc: 'អភិវឌ្ឍជំនាញភាពជាអ្នកដឹកនាំ និងយុទ្ធសាស្ត្រ...', img: 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=100' },
        { tag: 'សិល្បៈ & រចនា', title: 'បរិញ្ញាបត្រ រចនាអន្តរកម្ម', desc: 'រួមបញ្ចូលភាពច្នៃប្រឌិតជាមួយបច្ចេកវិទ្យា...', img: 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=100' }
    ];

    const programsBody = document.getElementById('cms-programs-table');
    if (programsBody) {
        mockPrograms.forEach(prog => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><img src="${prog.img}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 0.5rem;" alt="img"></td>
                <td><span class="status-badge" style="background: var(--admin-primary); color: white;">${prog.tag}</span></td>
                <td><strong>${prog.title}</strong></td>
                <td style="max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${prog.desc}</td>
                <td>
                    <button class="action-btn" title="Edit"><i class="fa-solid fa-pen"></i></button>
                    <button class="action-btn" title="Delete" style="color: #ef4444;"><i class="fa-solid fa-trash"></i></button>
                </td>
            `;
            programsBody.appendChild(tr);
        });
    }

});
