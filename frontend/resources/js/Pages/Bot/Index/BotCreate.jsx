import styled from "styled-components";
import Modal from 'react-bootstrap/Modal';
import {Button} from "react-bootstrap";
import {useState} from "react";

const FormGroup = styled.div.attrs({
    className: 'form-group'
})`
  margin-bottom: 6px;
`

export function BotCreate({ showForm, handleClose, timeZones, projects, createBot }) {

    const [name, setName] = useState('');
    const [token, setToken] = useState('');
    const [telegramLink, setTelegramLink] = useState('');
    const [enable, setEnable] = useState(0);
    const [timeZone, setTimeZone] = useState('');
    const [project, setProject] = useState(-1);

    return <Modal show={showForm} onHide={handleClose} >
        <Modal.Header closeButton>
            <Modal.Title>Добавить бота</Modal.Title>
        </Modal.Header>
        <Modal.Body>
            <FormGroup>
                <label htmlFor="botName">Название</label>
                <input type="text" className="form-control" id="botName" name="name"
                       value={name} onChange={e => setName(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botToken">Токен</label>
                <input type="text" className="form-control" id="botToken" name="token"
                       value={token} onChange={e => setToken(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label className="form-label" htmlFor="inputLink">Ссылка в телеграме</label>
                <input type="text" className="form-control" id="inputLink" name="link"
                       value={telegramLink} onChange={e => setTelegramLink(e.target.value)}/>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botActive">Включен</label>
                <select className="form-control" id="botActive" name="enable"
                        value={enable} onChange={e => setEnable(parseInt(e.target.value, 10))} required>
                    <option value="1">Да</option>
                    <option value="0">Нет</option>
                </select>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botTimezone">Часовой пояс</label>
                <select className="form-control" id="botTimezone" name="timeZone"
                        value={timeZone} onChange={e => setTimeZone(e.target.value)} required>
                    {
                        timeZones.map((timeZone, index) => {
                            return <option key={index} value={timeZone.value}>{ timeZone.name }</option>;
                        })
                    }
                </select>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botTimezone">Проект</label>
                <select className="form-control" id="project" name="project"
                        value={project} onChange={e => setProject(parseInt(e.target.value, 10))} required>
                    {
                        projects.map((project, index) => {
                            return <option key={index} value={parseInt(project.id, 10)}>{ project.name }</option>;
                        })
                    }
                </select>
            </FormGroup>
        </Modal.Body>
        <Modal.Footer>
            <Button variant="secondary" onClick={handleClose}>
                Закрыть
            </Button>
            <Button variant="primary" onClick={() => createBot(
                name,
                token,
                telegramLink,
                enable,
                timeZone === '' && timeZones.length > 0 ? timeZones[0].value : timeZone,
                project === -1 && projects.length > 0 ? parseInt(projects[0].id, 10) : project
            )}>
                Добавить
            </Button>
        </Modal.Footer>
    </Modal>;
}