// Gedeelde onderdelen voor de labs over interfaces: de code van de classes, uitleg per onderdeel en herbruikbare stappen.
// De classes zijn ingekort ten opzichte van de voorbeeldbestanden in example/interfaces/users, maar werken volgens hetzelfde idee.
// De uitkomsten worden gecontroleerd met verify_lab1.php tot en met verify_lab3.php.

// ---------- de interfaces en classes als code in het programma ----------

// Lab 1, scenario 1: twee classes achter dezelfde interface
const LISTING_TWO_ADDERS = `interface UserAdd
{
    public function add(string $name): void;
}

class ConsoleUserService implements UserAdd
{
    public function add(string $name): void
    {
        echo "Toegevoegd: " . $name . "\\n"; // @console-add
    }
}

class ListUserService implements UserAdd
{
    private array $names = [];

    public function add(string $name): void
    {
        $this->names[] = $name; // @list-add
    }

    public function getNames(): array
    {
        return $this->names; // @list-get
    }
}

function register(UserAdd $service, string $name): void
{
    $service->add($name); // @r-add
}
`;

// de twee interfaces voor toevoegen en verwijderen
const LISTING_ADD_REMOVE = `interface UserAdd
{
    public function add(string $name): void;
}

interface UserRemove
{
    public function remove(string $name): void;
}
`;

const LISTING_CONTROLLER = `class UserController
{
    public function addUser(UserAdd $service, string $name): void
    {
        $service->add($name); // @c-add
    }

    public function removeUser(UserRemove $service, string $name): void
    {
        $service->remove($name); // @c-remove
    }
}
`;

// na het verhuizen: add() staat in een eigen class
const LISTING_MOVED = `class UserService implements UserRemove
{
    public function remove(string $name): void
    {
        echo "UserService verwijdert " . $name . "\\n"; // @s-remove
    }
}

class UserCreationService implements UserAdd
{
    public function add(string $name): void
    {
        echo "UserCreationService voegt toe: " . $name . "\\n"; // @cs-add
    }
}
`;

// voor het verhuizen en erna in een programma: de oude class OldUserService doet nog alles
const LISTING_BEFORE_AFTER = `class OldUserService implements UserAdd, UserRemove
{
    public function add(string $name): void
    {
        echo "OldUserService voegt toe: " . $name . "\\n"; // @old-add
    }

    public function remove(string $name): void
    {
        echo "OldUserService verwijdert " . $name . "\\n"; // @old-remove
    }
}

class UserCreationService implements UserAdd
{
    public function add(string $name): void
    {
        echo "UserCreationService voegt toe: " . $name . "\\n"; // @cs-add
    }
}
`;

// een class met twee interfaces
const LISTING_RECORDING = `class RecordingUserService implements UserAdd, UserRemove
{
    private array $log = [];

    public function add(string $name): void
    {
        $this->log[] = "+" . $name; // @rec-add
    }

    public function remove(string $name): void
    {
        $this->log[] = "-" . $name; // @rec-remove
    }

    public function getLog(): array
    {
        return $this->log; // @rec-get
    }
}

function register(UserAdd $service, string $name): void
{
    $service->add($name); // @r-add
}

function unregister(UserRemove $service, string $name): void
{
    $service->remove($name); // @u-remove
}
`;

// interface die een interface uitbreidt
const LISTING_RESTORE = `interface UserRemove
{
    public function remove(string $name): void;
}

interface UserRestore extends UserRemove
{
    public function restore(string $name): void;
}

class PermanentRemovalService implements UserRemove
{
    public function remove(string $name): void
    {
        echo $name . " is definitief verwijderd\\n"; // @p-remove
    }
}

class ArchivingRemovalService implements UserRestore
{
    public function remove(string $name): void
    {
        echo $name . " is gearchiveerd\\n"; // @a-remove
    }

    public function restore(string $name): void
    {
        echo $name . " is teruggezet\\n"; // @a-restore
    }
}

function undoRemove(UserRemove $service, string $name): void
{
    if (!$service instanceof UserRestore) { // @undo-if
        echo "Terugzetten kan niet\\n"; // @undo-no
        return;
    }

    $service->restore($name); // @undo-yes
}
`;

// Lab 3: de controller is nog getypt op de class
const LISTING_CONTROLLER_BUG_CLASS = `class UserController
{
    public function addUser(UserService $service, string $name): void
    {
        $service->add($name); // @c-add
    }

    public function removeUser(UserRemove $service, string $name): void
    {
        $service->remove($name); // @c-remove
    }
}
`;

// Lab 3: update() staat er wel, maar "implements UserUpdate" ontbreekt
const LISTING_UPDATE_INTERFACES = `interface UserAdd
{
    public function add(string $name): void;
}

interface UserUpdate
{
    public function update(string $name): void;
}
`;

const updateService = (implementsList) => `class UserService implements ${implementsList}
{
    public function add(string $name): void
    {
        echo "Toegevoegd: " . $name . "\\n"; // @s-add
    }

    public function update(string $name): void
    {
        echo "Aangepast: " . $name . "\\n"; // @s-update
    }
}
`;

const LISTING_UPDATE_CONTROLLER = `class UserController
{
    public function addUser(UserAdd $service, string $name): void
    {
        $service->add($name); // @c-add
    }

    public function updateUser(UserUpdate $service, string $name): void
    {
        $service->update($name); // @c-update
    }
}
`;

// ---------- uitleg per onderdeel ----------

const MEMBERS_TWO_ADDERS = {
    iface: {
        title: 'interface UserAdd',
        code: 'interface UserAdd\n{\n    public function add(string $name): void;\n}',
        text: 'Het contract. Er staat geen code in: alleen dat een UserAdd een method add() heeft met deze parameter en dit return type.',
    },
    console: {
        title: 'ConsoleUserService implements UserAdd',
        code: 'public function add(string $name): void',
        text: 'Deze add() toont de naam meteen op het scherm.',
    },
    list: {
        title: 'ListUserService implements UserAdd',
        code: 'private array $names = [];\n$this->names[] = $name;',
        text: 'Deze add() toont niets, maar bewaart de naam in de private array $names. getNames() geeft die array terug. getNames() hoort niet bij de interface.',
    },
    register: {
        title: 'register(UserAdd $service, string $name)',
        code: 'function register(UserAdd $service, string $name): void',
        text: 'Het type is de interface. De functie weet alleen dat er een add() is. Welke code draait hangt af van het object.',
    },
};

const MEMBERS_MOVE = {
    controller: {
        title: 'UserController',
        code: 'public function addUser(UserAdd $service, string $name): void',
        text: 'De controller vraagt per method een kleine interface. Er staat geen enkele service class in.',
    },
    old: {
        title: 'OldUserService (voor het verhuizen)',
        code: 'class OldUserService implements UserAdd, UserRemove',
        text: 'Deze class doet nog alles zelf. Hij heet hier OldUserService zodat je hem naast de nieuwe class kunt zien.',
    },
    created: {
        title: 'UserCreationService (na het verhuizen)',
        code: 'class UserCreationService implements UserAdd',
        text: 'add() is hierheen verplaatst. Omdat de class dezelfde interface implementeert, past hij op precies dezelfde plek.',
    },
};

const MEMBERS_RECORDING = {
    two: {
        title: 'implements UserAdd, UserRemove',
        code: 'class RecordingUserService implements UserAdd, UserRemove',
        text: 'Eén class met twee contracten. Een object ervan is een UserAdd en ook een UserRemove.',
    },
    log: {
        title: 'private array $log',
        code: '$this->log[] = "+" . $name;',
        text: 'add() en remove() schrijven allebei in dezelfde array, dus je ziet dat het om hetzelfde object gaat. getLog() geeft de array terug.',
    },
};

const MEMBERS_RESTORE = {
    extends: {
        title: 'interface UserRestore extends UserRemove',
        code: 'interface UserRestore extends UserRemove',
        text: 'Wie UserRestore implementeert moet restore() én remove() hebben, en is dus ook een UserRemove.',
    },
    check: {
        title: '$service instanceof UserRestore',
        code: 'if (!$service instanceof UserRestore) { ... }',
        text: 'Het type van de parameter belooft alleen remove(). Met instanceof controleer je of het object ook restore() kan.',
    },
};

const MEMBERS_BUG_CLASS = {
    typed: {
        title: 'addUser(UserService $service, ...)',
        code: 'public function addUser(UserService $service, string $name): void',
        text: 'Het type is de class UserService. Alleen objecten van die class (of een child) passen erin.',
    },
    created: {
        title: 'UserCreationService implements UserAdd',
        code: 'class UserCreationService implements UserAdd',
        text: 'De nieuwe plek van add(). Het is geen UserService en er is geen overerving: wat ze kunnen delen is een interface.',
    },
};

const MEMBERS_BUG_IMPLEMENTS = {
    service: {
        title: 'UserService',
        code: 'public function update(string $name): void',
        text: 'De class heeft een add() en een update(). Of een object ergens past hangt af van wat er achter implements staat.',
    },
    controller: {
        title: 'updateUser(UserUpdate $service, ...)',
        code: 'public function updateUser(UserUpdate $service, string $name): void',
        text: 'PHP controleert of het object een UserUpdate is. Een method met de juiste naam is niet genoeg.',
    },
};

// bouwt het paneel op in het element
function renderMembers(container, members, className) {
    container.replaceChildren();
    if (!members) {
        container.hidden = true;
        return;
    }
    container.hidden = false;

    const summary = document.createElement('summary');
    summary.textContent = `${className}: wat doen de onderdelen?`;
    container.append(summary);

    for (const member of Object.values(members)) {
        const section = document.createElement('section');
        section.className = 'member';

        const heading = document.createElement('h3');
        heading.textContent = member.title;

        const pre = document.createElement('pre');
        const code = document.createElement('code');
        code.textContent = member.code;
        pre.append(code);

        const text = document.createElement('p');
        text.textContent = member.text;

        section.append(heading, pre, text);
        container.append(section);
    }
}

// ---------- herbruikbare stappen ----------

// new van een class zonder constructor
function newSteps(at, cls, id, varName, props = {}) {
    return [
        {
            at,
            say: `new ${cls}() maakt een object. $${varName} wijst ernaar.`,
            ops: [['new', id, cls, props, {}], ['set', varName, ref(id)]],
        },
    ];
}

// Een functie of controller method krijgt een service mee en roept daar een method op aan.
//   at       regel van de aanroep in het script
//   outer    naam van het frame van de functie, thisId als het een method van de controller is
//   type     het type van de parameter $service
//   id, cls  het object dat wordt meegegeven en zijn echte class
//   innerAt  regel in de functie die $service->method() aanroept
//   bodyAt   regel in de method van de class
function serviceSteps({ at, outer, thisId = null, type, id, cls, name, method, innerAt, bodyAt, effectSay, effectOps }) {
    const params = { ...(thisId ? { this: ref(thisId) } : {}), service: ref(id), name };
    return [
        {
            at,
            say: `${outer} krijgt het object mee. De parameter $service heeft het type ${type}. Het object is een ${cls}, en die implementeert ${type}, dus dit mag.`,
            ops: [['push', outer, params]],
        },
        {
            at: innerAt,
            say: `$service->${method}() wordt aangeroepen. PHP kijkt naar het object zelf: dat is een ${cls}, dus ${cls}::${method}() draait.`,
            ops: [['push', `${cls}::${method}()`, { this: ref(id), name }]],
        },
        { at: bodyAt, say: effectSay, ops: effectOps },
        { at: innerAt, say: `${cls}::${method}() is klaar en zijn frame verdwijnt.`, ops: [['pop']] },
        { at, say: `${outer} is klaar en zijn frame verdwijnt.`, ops: [['pop']] },
    ];
}
