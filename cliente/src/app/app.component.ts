import { Component } from '@angular/core';
import { RouterOutlet } from '@angular/router';
import { NavbarComponent } from './shared/components/navbar/navbar.component';
import { PlayerBarComponent } from './shared/components/player/player-bar.component';

@Component({
  selector: 'app-root',
  standalone: true,
  imports: [RouterOutlet, NavbarComponent, PlayerBarComponent],
  template: `
    <app-navbar />
    <main>
      <router-outlet />
    </main>
    <app-player-bar />
  `,
  styles: [`
    main {
      min-height: calc(100vh - 64px - 80px);
    }
  `],
})
export class AppComponent {}
