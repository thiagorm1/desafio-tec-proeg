import { ChangeDetectionStrategy, Component, computed, signal } from '@angular/core';
import { DatePipe } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { forkJoin } from 'rxjs';
import { ApiService } from '../../core/api.service';
import { AuthService } from '../../core/auth.service';
import { Category, Project, Task } from '../../core/models';

@Component({ selector: 'app-dashboard-page', imports: [DatePipe, FormsModule], templateUrl: './dashboard.page.html', styleUrls: ['./dashboard.page.scss', './profile.page.scss', './task-list.page.scss', './categories.page.scss', './projects.page.scss', './home.page.scss', './task-form.page.scss', './assignees.page.scss', './view-transition.page.scss'], changeDetection: ChangeDetectionStrategy.OnPush })
export class DashboardPage {
  protected readonly projects = signal<Project[]>([]);
  protected readonly tasks = signal<Task[]>([]);
  protected readonly categories = signal<Category[]>([]);
  protected readonly loading = signal(true);
  protected readonly notice = signal('');
  protected readonly activeView = signal<'inicio' | 'tarefas' | 'lista' | 'projetos' | 'categorias' | 'perfil'>('inicio');
  protected readonly selectedProjectId = signal<number | null>(null);
  protected readonly categoryFilter = signal<number | null>(null);
  protected readonly searchTerm = signal('');
  protected readonly taskFormOpen = signal(false);
  protected readonly projectFormOpen = signal(false);
  protected readonly categoryFormOpen = signal(false);
  protected readonly editingCategoryId = signal<number | null>(null);
  protected readonly listStatus = signal<'todos' | Task['status']>('todos');
  protected readonly listPriority = signal<'todas' | Task['priority']>('todas');
  protected readonly listDueDate = signal('');
  protected readonly projectSearchTerm = signal('');
  protected readonly projectStageFilter = signal<'todos' | 'andamento' | 'planejamento' | 'concluido'>('todos');
  protected readonly selectedProject = computed(() => this.projects().find((project) => project.id === this.selectedProjectId()) ?? null);
  protected readonly visibleTasks = computed(() => {
    const term = this.searchTerm().trim().toLocaleLowerCase();
    return this.tasks().filter((task) => (this.selectedProjectId() === null || task.project_id === this.selectedProjectId()) && (this.categoryFilter() === null || task.categories.some((category) => category.id === this.categoryFilter())) && (!term || `${task.title} ${task.description ?? ''}`.toLocaleLowerCase().includes(term)));
  });
  protected readonly pendingTasks = computed(() => this.visibleTasks().filter((task) => task.status === 'pendente'));
  protected readonly progressTasks = computed(() => this.visibleTasks().filter((task) => task.status === 'em_andamento'));
  protected readonly doneTasks = computed(() => this.visibleTasks().filter((task) => task.status === 'concluida'));
  protected readonly listedTasks = computed(() => this.visibleTasks().filter((task) => (this.listStatus() === 'todos' || task.status === this.listStatus()) && (this.listPriority() === 'todas' || task.priority === this.listPriority()) && (!this.listDueDate() || task.due_date === this.listDueDate())));
  protected readonly upcomingTasks = computed(() => this.tasks().filter((task) => task.status !== 'concluida').slice().sort((a, b) => a.due_date.localeCompare(b.due_date)).slice(0, 5));
  protected readonly activeTasksCount = computed(() => this.tasks().filter((task) => task.status !== 'concluida').length);
  protected readonly filteredProjects = computed(() => {
    const term = this.projectSearchTerm().trim().toLocaleLowerCase();
    return this.projects().filter((project) => (this.projectStageFilter() === 'todos' || this.projectStage(project) === this.projectStageFilter()) && (!term || `${project.title} ${project.description ?? ''}`.toLocaleLowerCase().includes(term)));
  });
  protected projectTitle = ''; protected projectDescription = ''; protected categoryDescription = '';
  protected editingCategoryDescription = '';
  protected taskTitle = ''; protected taskDescription = ''; protected taskProjectId: number | null = null;
  protected taskPriority: Task['priority'] = 'media'; protected taskDueDate = ''; protected taskCategoryIds: number[] = []; protected taskAssigneeName = ''; protected taskAssigneeNames: string[] = [];

  constructor(protected readonly auth: AuthService, private readonly api: ApiService) { this.load(); }

  protected load(): void {
    this.loading.set(true);
    forkJoin({ projects: this.api.projects(), tasks: this.api.tasks(), categories: this.api.categories() }).subscribe({
      next: ({ projects, tasks, categories }) => { this.projects.set(projects.data); this.tasks.set(tasks.data); this.categories.set(categories.data); this.loading.set(false); },
      error: () => { this.notice.set('Não foi possível carregar seus dados. Entre novamente e tente de novo.'); this.loading.set(false); },
    });
  }

  protected createProject(): void { if (!this.projectTitle.trim()) return; this.api.createProject({ title: this.projectTitle, description: this.projectDescription || null }).subscribe({ next: () => { this.projectTitle = ''; this.projectDescription = ''; this.projectFormOpen.set(false); this.flash('Projeto criado.'); this.load(); }, error: (e) => this.flash(e.error?.message ?? 'Não foi possível criar o projeto.') }); }
  protected createCategory(): void { if (!this.categoryDescription.trim()) return; this.api.createCategory(this.categoryDescription).subscribe({ next: () => { this.categoryDescription = ''; this.flash('Categoria criada.'); this.load(); }, error: (e) => this.flash(e.error?.message ?? 'Não foi possível criar a categoria.') }); }
  protected beginCategoryEdit(category: Category): void { this.editingCategoryId.set(category.id); this.editingCategoryDescription = category.description; }
  protected cancelCategoryEdit(): void { this.editingCategoryId.set(null); this.editingCategoryDescription = ''; }
  protected saveCategory(category: Category): void { if (!this.editingCategoryDescription.trim()) return; this.api.updateCategory(category.id, this.editingCategoryDescription).subscribe({ next: () => { this.cancelCategoryEdit(); this.flash('Categoria atualizada.'); this.load(); }, error: (e) => this.flash(e.error?.message ?? 'Não foi possível atualizar a categoria.') }); }
  protected createTask(): void { if (!this.taskTitle.trim() || !this.taskProjectId || !this.taskDueDate) { this.flash('Informe título, projeto e prazo da tarefa.'); return; } this.api.createTask({ title: this.taskTitle, description: this.taskDescription || null, project_id: this.taskProjectId, priority: this.taskPriority, status: 'pendente', due_date: this.taskDueDate, category_ids: this.taskCategoryIds, assignees: this.taskAssigneeNames.map((name) => ({ name })) }).subscribe({ next: () => { this.taskTitle = ''; this.taskDescription = ''; this.taskDueDate = ''; this.taskCategoryIds = []; this.taskAssigneeName = ''; this.taskAssigneeNames = []; this.flash('Tarefa criada.'); this.load(); }, error: (e) => this.flash(e.error?.message ?? 'Não foi possível criar a tarefa.') }); }
  protected changeStatus(task: Task, status: Task['status']): void { this.api.updateTask(task.id, { status }).subscribe({ next: () => this.load(), error: () => this.flash('Não foi possível atualizar o status.') }); }
  protected removeTask(id: number): void { this.api.deleteTask(id).subscribe({ next: () => { this.flash('Tarefa removida.'); this.load(); }, error: () => this.flash('Não foi possível remover a tarefa.') }); }
  protected removeProject(id: number): void { this.api.deleteProject(id).subscribe({ next: () => { this.flash('Projeto removido.'); this.load(); }, error: () => this.flash('Não foi possível remover o projeto.') }); }
  protected removeCategory(id: number): void { this.api.deleteCategory(id).subscribe({ next: () => { this.flash('Categoria removida.'); this.load(); }, error: () => this.flash('Não foi possível remover a categoria.') }); }
  protected markTaskDone(task: Task): void { this.changeStatus(task, 'concluida'); }
  protected toggleCategory(id: number, checked: boolean): void { this.taskCategoryIds = checked ? [...this.taskCategoryIds, id] : this.taskCategoryIds.filter((item) => item !== id); }
  protected addTaskAssignee(): void { const name = this.taskAssigneeName.trim(); if (!name || this.taskAssigneeNames.some((item) => item.toLocaleLowerCase() === name.toLocaleLowerCase())) return; this.taskAssigneeNames = [...this.taskAssigneeNames, name]; this.taskAssigneeName = ''; }
  protected removeTaskAssignee(name: string): void { this.taskAssigneeNames = this.taskAssigneeNames.filter((item) => item !== name); }
  protected initials(name: string): string { return name.split(/\s+/).filter(Boolean).slice(0, 2).map((part) => part[0]?.toLocaleUpperCase()).join(''); }
  protected setView(view: 'inicio' | 'tarefas' | 'lista' | 'projetos' | 'categorias' | 'perfil'): void { this.activeView.set(view); }
  protected selectProject(projectId: number | null): void { this.selectedProjectId.set(projectId); this.taskProjectId = projectId; }
  protected setCategoryFilter(categoryId: number | null): void { this.categoryFilter.set(categoryId); }
  protected setSearchTerm(term: string): void { this.searchTerm.set(term); }
  protected setListStatus(status: 'todos' | Task['status']): void { this.listStatus.set(status); }
  protected setListPriority(priority: 'todas' | Task['priority']): void { this.listPriority.set(priority); }
  protected setListDueDate(dueDate: string): void { this.listDueDate.set(dueDate); }
  protected setProjectSearchTerm(term: string): void { this.projectSearchTerm.set(term); }
  protected setProjectStageFilter(stage: 'todos' | 'andamento' | 'planejamento' | 'concluido'): void { this.projectStageFilter.set(stage); }
  protected openProject(project: Project): void { this.selectProject(project.id); this.setView('tarefas'); }
  protected projectTitleFor(task: Task): string { return this.projects().find((project) => project.id === task.project_id)?.title ?? `Projeto ${task.project_id}`; }
  protected projectTasks(project: Project): Task[] { return this.tasks().filter((task) => task.project_id === project.id); }
  protected projectStage(project: Project): 'andamento' | 'planejamento' | 'concluido' { const tasks = this.projectTasks(project); if (!tasks.length || tasks.every((task) => task.status === 'pendente')) return 'planejamento'; return tasks.every((task) => task.status === 'concluida') ? 'concluido' : 'andamento'; }
  protected projectStageLabel(project: Project): string { return { andamento: 'Em andamento', planejamento: 'Planejamento', concluido: 'Concluído' }[this.projectStage(project)]; }
  protected projectDoneCount(project: Project): number { return this.projectTasks(project).filter((task) => task.status === 'concluida').length; }
  protected projectProgress(project: Project): number { const count = this.projectTasks(project).length; return count ? Math.round((this.projectDoneCount(project) / count) * 100) : 0; }
  protected projectNearestDueDate(project: Project): string | null { return this.projectTasks(project).filter((task) => task.status !== 'concluida').map((task) => task.due_date).sort()[0] ?? null; }
  protected projectCategories(project: Project): Category[] { const byId = new Map<number, Category>(); this.projectTasks(project).flatMap((task) => task.categories).forEach((category) => byId.set(category.id, category)); return [...byId.values()]; }
  protected taskStatusCount(status: Task['status']): number { return this.tasks().filter((task) => task.status === status).length; }
  protected taskStatusPercent(status: Task['status']): number { return this.tasks().length ? Math.round((this.taskStatusCount(status) / this.tasks().length) * 100) : 0; }
  protected taskCountForCategory(category: Category): number { return this.tasks().filter((task) => task.categories.some((item) => item.id === category.id)).length; }
  protected priorityLabel(priority: Task['priority']): string { return { baixa: 'Baixa', media: 'Média', alta: 'Alta' }[priority]; }
  protected statusLabel(status: Task['status']): string { return { pendente: 'Pendente', em_andamento: 'Em andamento', concluida: 'Concluída' }[status]; }
  private flash(message: string): void { this.notice.set(message); window.setTimeout(() => this.notice.set(''), 4000); }
}
